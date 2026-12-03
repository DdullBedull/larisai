<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Menu & Resep</h2>
            <a href="{{ route('menus.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold rounded-md uppercase">+ Tambah</a>
        </div>
    </x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif
        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr><th class="p-3">Menu</th><th class="p-3">Harga</th><th class="p-3">Resep</th><th class="p-3">Modal</th><th class="p-3">Margin</th><th class="p-3"></th></tr>
                </thead>
                <tbody>
                @forelse ($menus as $m)
                    @php
                        $hpp = $m->ingredients->sum(fn ($i) => $i->pivot->quantity * $i->cost_per_unit);
                        $margin = $m->price > 0 ? round(($m->price - $hpp) / $m->price * 100) : 0;
                    @endphp
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $m->name }}</td>
                        <td class="p-3">Rp {{ number_format($m->price, 0, ',', '.') }}</td>
                        <td class="p-3 text-gray-600">
                            @forelse ($m->ingredients as $i)
                                {{ $i->name }} {{ rtrim(rtrim($i->pivot->quantity, '0'), '.') }}{{ $i->unit }}@if (! $loop->last), @endif
                            @empty
                                <span class="text-gray-400">belum ada resep</span>
                            @endforelse
                        </td>
                        <td class="p-3">Rp {{ number_format($hpp, 0, ',', '.') }}</td>
                        <td class="p-3">{{ $margin }}%</td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('menus.edit', $m) }}" class="text-indigo-600">Edit</a>
                            <form method="POST" action="{{ route('menus.destroy', $m) }}" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 ms-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada menu. Klik "+ Tambah".</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>