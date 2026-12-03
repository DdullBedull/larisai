@csrf
<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama bahan" />
        <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $ingredient?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="unit" value="Satuan" />
        <select id="unit" name="unit" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (['g' => 'gram (g)', 'ml' => 'mililiter (ml)', 'pcs' => 'buah (pcs)'] as $val => $label)
                <option value="{{ $val }}" @selected(old('unit', $ingredient?->unit) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('unit')" class="mt-1" />
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="stock" value="Stok sekarang" />
            <x-text-input id="stock" name="stock" type="number" step="0.01" class="block mt-1 w-full" :value="old('stock', $ingredient?->stock ?? 0)" required />
            <x-input-error :messages="$errors->get('stock')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="min_stock" value="Batas minimum" />
            <x-text-input id="min_stock" name="min_stock" type="number" step="0.01" class="block mt-1 w-full" :value="old('min_stock', $ingredient?->min_stock ?? 0)" required />
            <x-input-error :messages="$errors->get('min_stock')" class="mt-1" />
        </div>
    </div>
    <div>
        <x-input-label for="cost_per_unit" value="Harga beli per satuan (Rp)" />
        <x-text-input id="cost_per_unit" name="cost_per_unit" type="number" class="block mt-1 w-full" :value="old('cost_per_unit', $ingredient?->cost_per_unit ?? 0)" required />
        <x-input-error :messages="$errors->get('cost_per_unit')" class="mt-1" />
    </div>
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('ingredients.index') }}" class="ms-3 text-sm text-gray-600 underline">Batal</a>
</div>