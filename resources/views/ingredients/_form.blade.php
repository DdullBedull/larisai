@csrf
<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Nama bahan" />
        <x-text-input id="name" name="name" class="block mt-2 w-full rounded-xl border-gray-200" :value="old('name', $ingredient?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>
    
    <div>
        <x-input-label for="unit" value="Satuan" />
        <select id="unit" name="unit" class="block mt-2 w-full border-gray-200 rounded-xl shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @foreach (['g' => 'gram (g)', 'ml' => 'mililiter (ml)', 'pcs' => 'buah (pcs)'] as $val => $label)
                <option value="{{ $val }}" @selected(old('unit', $ingredient?->unit) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('unit')" class="mt-1" />
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <x-input-label for="stock" value="Stok Saat Ini" />
            <x-text-input id="stock" name="stock" type="number" step="0.01" class="block mt-2 w-full rounded-xl border-gray-200" :value="old('stock', $ingredient?->stock ?? 0)" required />
            <x-input-error :messages="$errors->get('stock')" class="mt-1" />
        </div>
        
        <div>
            <x-input-label for="min_stock" value="Batas Minimum Stok" />
            <x-text-input id="min_stock" name="min_stock" type="number" step="0.01" class="block mt-2 w-full rounded-xl border-gray-200" :value="old('min_stock', $ingredient?->min_stock ?? 0)" required />
            <x-input-error :messages="$errors->get('min_stock')" class="mt-1" />
        </div>
    </div>
    
    <div>
        <x-input-label for="cost_per_unit" value="Harga Beli per Satuan (Rp)" />
        <x-text-input id="cost_per_unit" name="cost_per_unit" type="number" class="block mt-2 w-full rounded-xl border-gray-200" :value="old('cost_per_unit', $ingredient?->cost_per_unit ?? 0)" required />
        <x-input-error :messages="$errors->get('cost_per_unit')" class="mt-1" />
    </div>

    <div class="pt-4 flex items-center gap-3">
        <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 rounded-xl px-6 py-3">Simpan Bahan</x-primary-button>
        <a href="{{ route('ingredients.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors">Batal</a>
    </div>
</div>