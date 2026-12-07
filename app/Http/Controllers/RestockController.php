<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RestockController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $target = now()->addDay();

        $menus = $user->menus()->with('ingredients')->get()->keyBy('id');

        $rows = TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.user_id', $user->shop_id)
            ->where('transactions.created_at', '>=', now()->subDays(28)->startOfDay())
            ->whereNotNull('transaction_items.menu_id')
            ->get(['transaction_items.menu_id', 'transaction_items.qty', 'transactions.created_at as sold_at']);

        // pakai hari yang sama dengan besok; kalau datanya belum ada, pakai semua hari
        $sameDay = $rows->filter(fn ($r) => Carbon::parse($r->sold_at)->dayOfWeek === $target->dayOfWeek);
        $basis = $sameDay->isNotEmpty() ? 'hari ' . $target->copy()->locale('id')->translatedFormat('l') . ' dalam 4 minggu terakhir'
                                        : 'rata-rata semua hari (data hari yang sama belum cukup)';
        $source = $sameDay->isNotEmpty() ? $sameDay : $rows;

        $dateCount = max(1, $source->map(fn ($r) => Carbon::parse($r->sold_at)->toDateString())->unique()->count());

        // prediksi porsi per menu + margin pengaman 10%
        $predicted = $source->groupBy('menu_id')
            ->map(fn ($g) => (int) ceil($g->sum('qty') / $dateCount * 1.1));

        $predictedMenus = [];
        $need = [];
        foreach ($predicted as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if (! $menu) {
                continue;
            }
            $predictedMenus[] = ['name' => $menu->name, 'qty' => $qty];
            foreach ($menu->ingredients as $ing) {
                $need[$ing->id] = ($need[$ing->id] ?? 0) + $qty * $ing->pivot->quantity;
            }
        }

        $items = $user->ingredients()->orderBy('name')->get()->map(function ($ing) use ($need) {
            $n = (float) ($need[$ing->id] ?? 0);
            $stock = (float) $ing->stock;
            $min = (float) $ing->min_stock;
            $buy = (int) ceil(max(0, $n + $min - $stock));

            return [
                'id' => $ing->id,
                'name' => $ing->name,
                'unit' => $ing->unit,
                'stock' => $stock,
                'need' => round($n, 2),
                'buy' => $buy,
                'cost' => (int) round($buy * $ing->cost_per_unit),
                'status' => $stock < $n ? 'kurang' : ($stock < $n + $min ? 'tipis' : 'cukup'),
            ];
        })->values();

        $targetLabel = $target->copy()->locale('id')->translatedFormat('l, d F Y');

        return view('restock.index', compact('items', 'predictedMenus', 'basis', 'targetLabel'));
    }

    public function receive(Request $request, Ingredient $ingredient)
    {
        abort_unless($ingredient->user_id === $request->user()->shop_id, 403);

        $data = $request->validate(['qty' => ['required', 'numeric', 'min:0.01']]);
        $ingredient->increment('stock', $data['qty']);

        return redirect()->route('restock.index')
            ->with('status', "Stok {$ingredient->name} bertambah " . (float) $data['qty'] . " {$ingredient->unit}.");
    }
}