<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index(Request $request)
    {
        $ingredients = $request->user()->ingredients()->orderBy('name')->get();

        return view('ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request)
    {
        $request->user()->ingredients()->create($this->validated($request));

        return redirect()->route('ingredients.index')->with('status', 'Bahan ditambahkan.');
    }

    public function edit(Request $request, Ingredient $ingredient)
    {
        abort_unless($ingredient->user_id === $request->user()->shop_id, 403);

        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        abort_unless($ingredient->user_id === $request->user()->shop_id, 403);
        $ingredient->update($this->validated($request));

        return redirect()->route('ingredients.index')->with('status', 'Bahan diperbarui.');
    }

    public function destroy(Request $request, Ingredient $ingredient)
    {
        abort_unless($ingredient->user_id === $request->user()->shop_id, 403);
        $ingredient->delete();

        return redirect()->route('ingredients.index')->with('status', 'Bahan dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'in:g,ml,pcs'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'cost_per_unit' => ['required', 'integer', 'min:0'],
        ]);
    }
}