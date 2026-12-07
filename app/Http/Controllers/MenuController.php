<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = $request->user()->menus()->with('ingredients')->orderBy('name')->get();

        return view('menus.index', compact('menus'));
    }

    public function create(Request $request)
    {
        $ingredients = $request->user()->ingredients()->orderBy('name')->get();

        return view('menus.create', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $menu = $request->user()->menus()->create([
            'name' => $data['name'],
            'price' => $data['price'],
        ]);
        $this->syncRecipe($menu, $request);

        return redirect()->route('menus.index')->with('status', 'Menu ditambahkan.');
    }

    public function edit(Request $request, Menu $menu)
    {
        abort_unless($menu->user_id === $request->user()->shop_id, 403);

        $ingredients = $request->user()->ingredients()->orderBy('name')->get();
        $recipe = $menu->ingredients()->get()
            ->mapWithKeys(fn ($i) => [$i->id => $i->pivot->quantity])
            ->all();

        return view('menus.edit', compact('menu', 'ingredients', 'recipe'));
    }

    public function update(Request $request, Menu $menu)
    {
        abort_unless($menu->user_id === $request->user()->shop_id, 403);

        $data = $this->validated($request);
        $menu->update(['name' => $data['name'], 'price' => $data['price']]);
        $this->syncRecipe($menu, $request);

        return redirect()->route('menus.index')->with('status', 'Menu diperbarui.');
    }

    public function destroy(Request $request, Menu $menu)
    {
        abort_unless($menu->user_id === $request->user()->shop_id, 403);
        $menu->delete();

        return redirect()->route('menus.index')->with('status', 'Menu dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'recipe' => ['nullable', 'array'],
            'recipe.*' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function syncRecipe(Menu $menu, Request $request): void
    {
        $sync = [];
        foreach ($request->input('recipe', []) as $id => $qty) {
            if ($qty !== null && $qty !== '' && (float) $qty > 0) {
                $sync[(int) $id] = ['quantity' => $qty];
            }
        }

        // hanya bahan milik user ini yang boleh masuk resep
        $valid = $request->user()->ingredients()
            ->whereIn('id', array_keys($sync))->pluck('id')->all();

        $menu->ingredients()->sync(array_intersect_key($sync, array_flip($valid)));
    }
}