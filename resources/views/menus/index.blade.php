<x-app-layout>
    <x-slot name="header">Menu & Resep</x-slot>
    <x-slot name="subheader">Atur daftar menu dan komposisi resep untuk perhitungan HPP otomatis.</x-slot>

    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-black text-gray-900">Daftar Menu</h3>
            <a href="{{ route('menus.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Menu
            </a>
        </div>

        @if (session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('status') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-6 py-4">Menu</th>
                            <th class="px-6 py-4">Harga Jual</th>
                            <th class="px-6 py-4">HPP (Modal)</th>
                            <th class="px-6 py-4">Margin</th>
                            <th class="px-6 py-4">Resep</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($menus as $m)
                            @php
                                $hpp = $m->ingredients->sum(fn ($i) => $i->pivot->quantity * $i->cost_per_unit);
                                $margin = $m->price > 0 ? round(($m->price - $hpp) / $m->price * 100) : 0;
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $m->name }}</td>
                                <td class="px-6 py-4 font-semibold text-emerald-700">Rp {{ number_format($m->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-gray-600">Rp {{ number_format($hpp, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $margin >= 30 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $margin }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 max-w-xs">
                                    <div class="truncate">
                                        @forelse ($m->ingredients as $i)
                                            {{ $i->name }} ({{ rtrim(rtrim($i->pivot->quantity, '0'), '.') }}{{ $i->unit }})@if (! $loop->last), @endif
                                        @empty
                                            <span class="text-gray-300 italic">Belum ada resep</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <a href="{{ route('menus.edit', $m) }}" class="text-emerald-600 font-bold hover:text-emerald-800 transition-colors">Edit</a>
                                    <form method="POST" action="{{ route('menus.destroy', $m) }}" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 font-bold hover:text-rose-800 transition-colors">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                    Belum ada menu. Silakan tambah menu pertama Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>