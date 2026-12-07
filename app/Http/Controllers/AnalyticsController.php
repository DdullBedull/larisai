<?php

namespace App\Http\Controllers;

use App\Models\TransactionItem;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $range = $this->range($request);
        $data = $this->summarize($request->user(), $range);

        return view('analytics.index', $data + ['range' => $range]);
    }

    public function ai(Request $request, GeminiService $gemini)
    {
        $user = $request->user();
        $range = $this->range($request);
        $s = $this->summarize($user, $range);

        if ($s['count'] === 0) {
            return response()->json(['message' => 'Belum ada data penjualan di periode ini.'], 422);
        }

        $dayLines = $s['days']->map(fn ($d) => "- {$d['day']} {$d['label']}: Rp "
            . number_format($d['revenue'], 0, ',', '.') . " ({$d['trx']} transaksi)")->implode("\n");
        $menuLines = $s['topMenus']->map(fn ($m) => "- {$m->menu_name}: {$m->qty} porsi")->implode("\n");
        $hourLines = $s['hours']->sortByDesc('trx')->take(3)
            ->map(fn ($h) => sprintf('- %02d.00-%02d.00: %d transaksi', $h['h'], $h['h'] + 1, $h['trx']))->implode("\n");
        $low = $user->ingredients()->whereColumn('stock', '<=', 'min_stock')->pluck('name')->implode(', ');

        $prompt = "Kamu adalah konsultan bisnis untuk UMKM kuliner di Indonesia.\n"
            . "Berikut ringkasan penjualan kedai \"{$user->shop_name}\" selama {$range} hari terakhir:\n"
            . 'Total omzet: Rp ' . number_format($s['revenue'], 0, ',', '.') . "\n"
            . "Jumlah transaksi: {$s['count']}\n"
            . 'Rata-rata per transaksi: Rp ' . number_format($s['avg'], 0, ',', '.') . "\n"
            . 'Omzet periode sebelumnya: Rp ' . number_format($s['prevRevenue'], 0, ',', '.') . "\n\n"
            . "Omzet per hari:\n{$dayLines}\n\nMenu terlaris:\n{$menuLines}\n\nJam paling ramai:\n{$hourLines}\n\n"
            . 'Bahan yang hampir habis: ' . ($low ?: 'tidak ada') . "\n\n"
            . "Berikan tepat 3 saran praktis dan spesifik untuk pemilik kedai berdasarkan data di atas "
            . "(promo, jadwal, atau stok). Aturan: bahasa Indonesia yang santai tapi profesional, "
            . "tiap saran satu kalimat maksimal 30 kata, awali dengan nomor 1., 2., 3., "
            . "jangan memakai tanda bintang atau markdown, dan jangan mengarang angka di luar data.";

        try {
            $advice = $gemini->generate($prompt);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => 'AI sedang sibuk: ' . $e->getMessage()], 502);
        }

        return response()->json(['advice' => $advice]);
    }

    private function range(Request $request): int
    {
        $r = $request->input('range', $request->query('range'));

        return in_array((string) $r, ['7', '30'], true) ? (int) $r : 7;
    }

    private function summarize($user, int $range): array
    {
        $from = now()->subDays($range - 1)->startOfDay();
        $prevFrom = $from->copy()->subDays($range);

        $base = $user->transactions()->where('created_at', '>=', $from);

        // omzet per hari (hari kosong tetap ditampilkan)
        $daily = (clone $base)
            ->selectRaw('DATE(created_at) as d, SUM(total) as revenue, COUNT(*) as trx')
            ->groupBy('d')->get()->keyBy('d');

        $days = collect();
        for ($i = 0; $i < $range; $i++) {
            $date = $from->copy()->addDays($i);
            $row = $daily->get($date->toDateString());
            $days->push([
                'label' => $date->format('d/m'),
                'day' => $date->copy()->locale('id')->translatedFormat('l'),
                'revenue' => (int) ($row->revenue ?? 0),
                'trx' => (int) ($row->trx ?? 0),
            ]);
        }

        $revenue = $days->sum('revenue');
        $count = $days->sum('trx');
        $avg = $count > 0 ? (int) round($revenue / $count) : 0;

        $prevRevenue = (int) $user->transactions()
            ->where('created_at', '>=', $prevFrom)->where('created_at', '<', $from)->sum('total');

        // menu terlaris
        $menus = TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.user_id', $user->shop_id)
            ->where('transactions.created_at', '>=', $from)
            ->selectRaw('menu_name, SUM(qty) as qty, SUM(subtotal) as revenue')
            ->groupBy('menu_name')->orderByDesc('qty')->get();
        $totalQty = (int) $menus->sum('qty');
        $topMenus = $menus->take(5);

        // jam ramai
        $hourRows = (clone $base)->selectRaw('HOUR(created_at) as h, COUNT(*) as trx')
            ->groupBy('h')->pluck('trx', 'h');
        $hours = collect(range(0, 23))->map(fn ($h) => ['h' => $h, 'trx' => (int) ($hourRows[$h] ?? 0)]);

        // insight otomatis (berbasis aturan)
        $insights = [];
        if ($revenue > 0) {
            $peakDay = $days->sortByDesc('revenue')->first();
            $insights[] = "Omzet tertinggi di hari {$peakDay['day']} ({$peakDay['label']}): Rp "
                . number_format($peakDay['revenue'], 0, ',', '.') . '.';

            $peakHour = $hours->sortByDesc('trx')->first();
            $insights[] = sprintf('Jam paling ramai sekitar %02d.00-%02d.00. Pastikan stok dan tenaga cukup di jam ini.',
                $peakHour['h'], $peakHour['h'] + 1);

            $best = $menus->first();
            if ($best && $totalQty > 0) {
                $pct = round($best->qty / $totalQty * 100);
                $insights[] = "{$best->menu_name} paling laris: {$pct}% dari semua porsi terjual.";
            }

            if ($prevRevenue > 0) {
                $change = round(($revenue - $prevRevenue) / $prevRevenue * 100);
                $insights[] = $change >= 0
                    ? "Omzet naik {$change}% dibanding {$range} hari sebelumnya."
                    : 'Omzet turun ' . abs($change) . "% dibanding {$range} hari sebelumnya. Pertimbangkan promo di hari sepi.";
            }
        }

        return compact('days', 'revenue', 'count', 'avg', 'prevRevenue', 'topMenus', 'totalQty', 'hours', 'insights');
    }
}