@csrf
<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Nama menu" />
        <x-text-input id="name" name="name" class="block mt-2 w-full rounded-xl border-gray-200" :value="old('name', $menu?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>
    
    <div>
        <x-input-label for="price" value="Harga jual (Rp)" />
        <x-text-input id="price" name="price" type="number" class="block mt-2 w-full rounded-xl border-gray-200" :value="old('price', $menu?->price)" required />
        <x-input-error :messages="$errors->get('price')" class="mt-1" />
    </div>
    
    <div>
        <x-input-label value="Resep per 1 porsi" class="mb-2" />
        @if ($ingredients->isEmpty())
            <div class="p-4 bg-amber-50 border border-amber-100 rounded-2xl text-sm text-amber-800">
                Belum ada bahan. <a href="{{ route('ingredients.create') }}" class="font-bold underline">Tambah bahan sekarang</a>.
            </div>
        @else
            <div class="border border-gray-100 rounded-2xl divide-y divide-gray-50 bg-white">
                @foreach ($ingredients as $i)
                    <div class="flex items-center justify-between gap-4 p-4">
                        <span class="text-sm font-medium text-gray-700">{{ $i->name }}</span>
                        <div class="flex items-center gap-2">
                            <input type="number" step="0.01" min="0" name="recipe[{{ $i->id }}]"
                                   value="{{ old('recipe.'.$i->id, $recipe[$i->id] ?? '') }}" placeholder="0"
                                   class="w-32 rounded-xl border-gray-200 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <span class="w-12 text-xs font-bold text-gray-400 uppercase">{{ $i->unit }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        <x-input-error :messages="$errors->get('recipe.*')" class="mt-1" />
    </div>

    <div class="pt-4 flex items-center gap-3">
        <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 rounded-xl px-6 py-3">Simpan Menu</x-primary-button>
        <a href="{{ route('menus.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors">Batal</a>
    </div>
</div>