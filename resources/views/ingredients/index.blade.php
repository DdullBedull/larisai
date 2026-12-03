<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Bahan Baku</h2>
            <a href="{{ route('ingredients.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold rounded-md uppercase">+ Tambah</a>
        </div>
    </x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif
        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr><th class="p-3">Bahan</th><th class="p-3">Stok</th><th class="p-3">Minimum</th><th class="p-3">Harga/satuan</th><th class="p-3">Status</th><th class="p-3"></th></tr>
                </thead>
                <tbody>
                @forelse ($ingredients as $i)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $i->name }}</td>
                        <td class="p-3">{{ rtrim(rtrim($i->stock, '0'), '.') }} {{ $i->unit }}</td>
                        <td class="p-3">{{ rtrim(rtrim($i->min_stock, '0'), '.') }} {{ $i->unit }}</td>
                        <td class="p-3">Rp {{ number_format($i->cost_per_unit, 0, ',', '.') }}</td>
                        <td class="p-3">
                            @if ($i->stock <= $i->min_stock)
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Hampir habis</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Aman</span>
                            @endif
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('ingredients.edit', $i) }}" class="text-indigo-600">Edit</a>
                            <form method="POST" action="{{ route('ingredients.destroy', $i) }}" class="inline" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 ms-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada bahan. Klik "+ Tambah".</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>