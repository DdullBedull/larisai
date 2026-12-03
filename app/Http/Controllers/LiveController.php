<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LiveController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $ingredients = $user->ingredients()->orderBy('name')->get()->map(fn ($i) => [
            'id' => $i->id,
            'name' => $i->name,
            'unit' => $i->unit,
            'stock' => (float) $i->stock,
            'min_stock' => (float) $i->min_stock,
            'low' => $i->stock <= $i->min_stock,
        ]);

        $todayQuery = $user->transactions()->whereDate('created_at', today());

        $recent = $user->transactions()->with('items')->latest()->take(8)->get()->map(fn ($t) => [
            'id' => $t->id,
            'time' => $t->created_at->format('H:i'),
            'total' => $t->total,
            'items' => $t->items->map(fn ($i) => $i->qty . 'x ' . $i->menu_name)->implode(', '),
        ]);

        return response()->json([
            'ingredients' => $ingredients,
            'today' => [
                'revenue' => (int) (clone $todayQuery)->sum('total'),
                'count' => (clone $todayQuery)->count(),
            ],
            'recent' => $recent,
        ]);
    }
}