<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $menus = $request->user()->menus()->orderBy('name')->get(['id', 'name', 'price']);

        return view('pos.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $user = $request->user();

        try {
            $transaction = DB::transaction(function () use ($data, $user) {
                $menus = $user->menus()->with('ingredients')
                    ->whereIn('id', collect($data['items'])->pluck('menu_id')->all())
                    ->get()->keyBy('id');

                $need = [];   // ingredient_id => total kebutuhan
                $lines = [];
                $total = 0;

                foreach ($data['items'] as $row) {
                    $menu = $menus->get($row['menu_id']);
                    if (! $menu) {
                        throw new \RuntimeException('Menu tidak ditemukan.');
                    }
                    $qty = (int) $row['qty'];

                    foreach ($menu->ingredients as $ing) {
                        $need[$ing->id] = ($need[$ing->id] ?? 0) + $ing->pivot->quantity * $qty;
                    }

                    $subtotal = $menu->price * $qty;
                    $total += $subtotal;
                    $lines[] = [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'price' => $menu->price,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $stocks = $user->ingredients()->whereIn('id', array_keys($need))
                    ->lockForUpdate()->get()->keyBy('id');

                foreach ($need as $id => $amount) {
                    $ing = $stocks->get($id);
                    if ($ing->stock < $amount) {
                        throw new \RuntimeException(
                            "Stok {$ing->name} tidak cukup (sisa " . (float) $ing->stock . " {$ing->unit})."
                        );
                    }
                    $ing->decrement('stock', $amount);
                }

                $transaction = $user->transactions()->create(['total' => $total]);
                $transaction->items()->createMany($lines);

                return $transaction;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Transaksi berhasil.', 'total' => $transaction->total]);
    }
}