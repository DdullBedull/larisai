<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">Rekomendasi Stok</h2>
    </x-slot>
    <x-slot name="subheader">
        Prediksi kebutuhan bahan berdasarkan penjualan dan resep.
    </x-slot>

    <div class="space-y-6" x-data="restock(@js($items))">
        @if (session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('status') }}</span>
            </div>
        @endif

        <div class="bg-emerald-700 text-white p-6 rounded-2xl">
            <div class="text-xs font-semibold uppercase tracking-wider text-amber-200 mb-2">✦ Prediksi untuk {{ $targetLabel }}</div>
            <p class="text-sm opacity-90">Dihitung dari penjualan {{ $basis }}, ditambah margin pengaman 10%.</p>
            @if (count($predictedMenus))
                <p class="text-sm mt-2">
                    <span class="font-bold">Perkiraan porsi:</span>
                    @foreach ($predictedMenus as $m){{ $m['name'] }} ±{{ $m['qty'] }}@if (! $loop->last), @endif @endforeach
                </p>
            @else
                <p class="text-sm mt-2">Belum ada data penjualan untuk dihitung. Lakukan transaksi di Kasir dulu.</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-6 py-4"></th>
                            <th class="px-6 py-4">Bahan</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4">Butuh Besok</th>
                            <th class="px-6 py-4">Saran Beli</th>
                            <th class="px-6 py-4">Estimasi Biaya</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($items as $i)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    @if ($i['buy'] > 0)
                                        <input type="checkbox" x-model="sel[{{ $i['id'] }}]" class="rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $i['name'] }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $i['stock'] + 0 }} {{ $i['unit'] }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $i['need'] + 0 }} {{ $i['unit'] }}</td>
                                <td class="px-6 py-4 font-semibold text-emerald-700">{{ $i['buy'] > 0 ? $i['buy'].' '.$i['unit'] : '-' }}</td>
                                <td class="px-6 py-4">
                                    @if ($i['buy'] > 0)
                                        <span class="text-gray-600">Rp {{ number_format($i['cost'], 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                        @if ($i['status'] === 'kurang') bg-rose-100 text-rose-700
                                        @elseif ($i['status'] === 'tipis') bg-amber-100 text-amber-700
                                        @else bg-emerald-100 text-emerald-700 @endif">
                                        {{ ucfirst($i['status']) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if ($i['buy'] > 0)
                                        <form method="POST" action="{{ route('restock.receive', $i['id']) }}">
                                            @csrf
                                            <button class="text-emerald-600 font-bold hover:text-emerald-800 transition-colors">Sudah dibeli</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-400 italic">
                                    Belum ada bahan yang perlu dipesan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 lg:p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <div class="text-xs text-gray-500 mb-1">Daftar belanja terpilih</div>
                <div class="text-xl font-bold text-gray-900" x-text="'Rp ' + total().toLocaleString('id-ID')"></div>
            </div>
            <button type="button" @click="copy()" class="px-5 py-2.5 rounded-xl border text-sm font-bold transition-all duration-200"
                :class="copied ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50'"
                x-text="copied ? 'Tersalin ✓' : 'Salin daftar belanja'"></button>
        </div>
    </div>

    <script>
        function restock(items) {
            return {
                items, sel: {}, copied: false,
                init() { this.items.forEach(i => { this.sel[i.id] = i.buy > 0; }); },
                chosen() { return this.items.filter(i => this.sel[i.id] && i.buy > 0); },
                total() { return this.chosen().reduce((s, i) => s + i.cost, 0); },
                async copy() {
                    const text = 'Daftar belanja:\n' + this.chosen().map(i => `- ${i.name} ${i.buy} ${i.unit}`).join('\n');
                    try { await navigator.clipboard.writeText(text); this.copied = true; } catch (e) {}
                },
            };
        }
    </script>
</x-app-layout>