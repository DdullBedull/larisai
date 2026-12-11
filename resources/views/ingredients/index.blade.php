<x-app-layout>
    <x-slot name="header">Bahan Baku</x-slot>
    <x-slot name="subheader">Kelola persediaan bahan baku dan pantau batas minimum stok.</x-slot>

    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-black text-gray-900">Daftar Bahan</h3>
            <a href="{{ route('ingredients.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Bahan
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
                            <th class="px-6 py-4">Bahan</th>
                            <th class="px-6 py-4">Stok Saat Ini</th>
                            <th class="px-6 py-4">Batas Minimum</th>
                            <th class="px-6 py-4">Harga/satuan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($ingredients as $i)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $i->name }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-700">{{ rtrim(rtrim($i->stock, '0'), '.') }} <span class="text-xs font-normal text-gray-400">{{ $i->unit }}</span></td>
                                <td class="px-6 py-4 text-gray-500">{{ rtrim(rtrim($i->min_stock, '0'), '.') }} <span class="text-xs text-gray-400">{{ $i->unit }}</span></td>
                                <td class="px-6 py-4 text-gray-600">Rp {{ number_format($i->cost_per_unit, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @if ($i->stock <= $i->min_stock)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            Hampir Habis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            Aman
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <a href="{{ route('ingredients.edit', $i) }}" class="text-emerald-600 font-bold hover:text-emerald-800 transition-colors">Edit</a>
                                    <form method="POST" action="{{ route('ingredients.destroy', $i) }}" class="inline" onsubmit="return confirm('Hapus bahan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 font-bold hover:text-rose-800 transition-colors">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                    Belum ada bahan. Silakan tambah bahan pertama Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>