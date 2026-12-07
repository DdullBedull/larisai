<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\TransactionItem;
use App\Services\GeminiService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index(Request $request)
    {
        $target = $this->target($request);
        $rows = $this->analyze($request->user(), $target);

        return view('pricing.index', compact('rows', 'target'));
    }

    public function apply(Request $request, Menu $menu)
    {
        abort_unless($menu->user_id === $request->user()->shop_id, 403);

        $data = $request->validate(['price' => ['required', 'integer', 'min:0']]);
        $menu->update(['price' => $data['price']]);

        return redirect()->route('pricing.index', ['margin' => $this->target($request)])
            ->with('status', "Harga {$menu->name} diubah jadi Rp " . number_format($data['price'], 0, ',', '.') . '.');
    }

    public function ai(Request $request, GeminiService $gemini)
    {
        $user = $request->user();
        $rows = collect($this->analyze($user, $this->target($request)))->where('hpp', '>', 0);

        if ($rows->isEmpty()) {
            return response()->json(['message' => 'Isi resep menu dulu supaya modal bisa dihitung.'], 422);
        }

        $lines = $rows->map(fn ($r) => "- {$r['name']}: harga Rp " . number_format($r['price'], 0, ',', '.')
            . ', modal Rp ' . number_format($r['hpp'], 0, ',', '.')
            . ", margin {$r['margin']}%, terjual {$r['qty']} porsi dalam 30 hari"
            . ($r['trend'] !== null ? ", tren {$r['trend']}%" : '')
            . ", kategori {$r['tag']}"
            . ($r['max_discount'] > 0 ? ', diskon maksimal aman Rp ' . number_format($r['max_discount'], 0, ',', '.') : ''))
            ->implode("\n");

        $prompt = "Kamu adalah konsultan bisnis untuk UMKM kuliner di Indonesia.\n"
            . "Data menu kedai \"{$user->shop_name}\":\n{$lines}\n\n"
            . 'Berikan tepat 3 ide promo konkret berdasarkan data di atas. Aturan: bahasa Indonesia santai tapi profesional, '
            . 'tiap ide 1 sampai 2 kalimat, awali dengan nomor 1., 2., 3., sebut nama menu dan angka diskon atau bundling-nya, '
            . 'jangan pernah memberi diskon melebihi batas diskon maksimal aman, jangan memakai tanda bintang atau markdown.';

        try {
            $ideas = $gemini->generate($prompt);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => 'AI sedang sibuk: ' . $e->getMessage()], 502);
        }

        return response()->json(['ideas' => $ideas]);
    }

    private function target(Request $request): int
    {
        return max(30, min(80, (int) ($request->input('margin', $request->query('margin', 60)))));
    }

    private function analyze($user, int $target): array
    {
        $from = now()->subDays(30)->startOfDay();
        $mid = now()->subDays(15)->startOfDay();

        $sold = TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.user_id', $user->shop_id)
            ->where('transactions.created_at', '>=', $from)
            ->whereNotNull('transaction_items.menu_id')
            ->get(['transaction_items.menu_id', 'transaction_items.qty', 'transactions.created_at as sold_at'])
            ->groupBy('menu_id');

        $rows = $user->menus()->with('ingredients')->orderBy('name')->get()->map(function ($m) use ($sold, $mid, $target) {
            $hpp = (int) round($m->ingredients->sum(fn ($i) => $i->pivot->quantity * $i->cost_per_unit));
            $items = $sold->get($m->id, collect());
            $qty = (int) $items->sum('qty');
            $recent = (int) $items->filter(fn ($r) => Carbon::parse($r->sold_at)->gte($mid))->sum('qty');
            $older = $qty - $recent;

            return [
                'id' => $m->id,
                'name' => $m->name,
                'price' => (int) $m->price,
                'hpp' => $hpp,
                'margin' => $m->price > 0 ? (int) round(($m->price - $hpp) / $m->price * 100) : 0,
                'qty' => $qty,
                'trend' => $older > 0 ? (int) round(($recent - $older) / $older * 100) : null,
                'suggested' => $hpp > 0 ? (int) (ceil($hpp / (1 - $target / 100) / 500) * 500) : null,
                // diskon terbesar yang masih menyisakan margin minimal 40%
                'max_discount' => $hpp > 0 ? max(0, $m->price - (int) (ceil($hpp / 0.6 / 500) * 500)) : 0,
            ];
        })->all();

        $qtys = collect($rows)->where('hpp', '>', 0)->pluck('qty')->sort()->values();
        $median = $qtys->isEmpty() ? 0 : $qtys[intdiv($qtys->count(), 2)];

        foreach ($rows as &$r) {
            if ($r['hpp'] === 0) {
                $r['tag'] = 'Resep kosong';
                $r['advice'] = 'Isi resep di halaman Menu agar modal bisa dihitung.';
                continue;
            }

            $highVol = $r['qty'] > 0 && $r['qty'] >= $median;
            $okMargin = $r['margin'] >= $target;
            $down = $r['trend'] !== null && $r['trend'] < 0;

            if ($highVol && $okMargin) {
                $r['tag'] = 'Bintang';
                $r['advice'] = 'Laris dan margin sehat. Pertahankan harga dan jaga stok bahannya.';
            } elseif ($highVol) {
                $r['tag'] = 'Andalan';
                $r['advice'] = "Laris tapi margin baru {$r['margin']}% (target {$target}%). Naikkan harga ke Rp "
                    . number_format($r['suggested'], 0, ',', '.')
                    . ($down ? ', tapi hati-hati karena penjualannya sedang turun.' : ' secara bertahap.');
            } elseif ($okMargin) {
                $r['tag'] = 'Potensi';
                $r['advice'] = $r['max_discount'] > 0
                    ? 'Margin sehat tapi kurang laku. Cocok dipromosikan: diskon sampai Rp '
                        . number_format($r['max_discount'], 0, ',', '.') . ' masih aman.'
                    : 'Margin sehat tapi kurang laku. Coba bundling dengan menu terlaris.';
            } else {
                $r['tag'] = 'Evaluasi';
                $r['advice'] = 'Sepi dan margin tipis. Pertimbangkan ubah resep atau porsi, atau keluarkan dari menu.';
            }
        }
        unset($r);

        return $rows;
    }
}