@csrf
<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama menu" />
        <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $menu?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="price" value="Harga jual (Rp)" />
        <x-text-input id="price" name="price" type="number" class="block mt-1 w-full" :value="old('price', $menu?->price)" required />
        <x-input-error :messages="$errors->get('price')" class="mt-1" />
    </div>
    <div>
        <x-input-label value="Resep per 1 porsi (kosongkan jika bahan tidak dipakai)" />
        @if ($ingredients->isEmpty())
            <p class="mt-2 text-sm text-gray-500">Belum ada bahan. <a href="{{ route('ingredients.create') }}" class="underline text-indigo-600">Tambah bahan dulu</a>.</p>
        @else
            <div class="mt-2 border rounded-md divide-y">
                @foreach ($ingredients as $i)
                    <div class="flex items-center justify-between gap-3 p-3">
                        <span class="text-sm">{{ $i->name }}</span>
                        <div class="flex items-center gap-2">
                            <input type="number" step="0.01" min="0" name="recipe[{{ $i->id }}]"
                                   value="{{ old('recipe.'.$i->id, $recipe[$i->id] ?? '') }}" placeholder="0"
                                   class="w-28 border-gray-300 rounded-md shadow-sm text-sm">
                            <span class="w-8 text-sm text-gray-500">{{ $i->unit }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        <x-input-error :messages="$errors->get('recipe.*')" class="mt-1" />
    </div>
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('menus.index') }}" class="ms-3 text-sm text-gray-600 underline">Batal</a>
</div>