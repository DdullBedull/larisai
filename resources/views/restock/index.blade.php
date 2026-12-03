<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Rekomendasi Stok</h2></x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6" x-data="restock(@js($items))">
        @if (session('status'))
            <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <div class="bg-emerald-700 text-white p-4 sm:rounded-lg">
            <div class="text-xs font-semibold uppercase tracking-wide text-amber-300 mb-1">✦ Prediksi untuk {{ $targetLabel }}</div>
            <p class="text-sm">Dihitung dari penjualan {{ $basis }}, ditambah margin pengaman 10%.</p>
            @if (count($predictedMenus))
                <p class="text-sm mt-2">
                    Perkiraan porsi:
                    @foreach ($predictedMenus as $m){{ $m['name'] }} ±{{ $m['qty'] }}@if (! $loop->last), @endif @endforeach
                </p>
            @else
                <p class="text-sm mt-2">Belum ada data penjualan untuk dihitung. Lakukan transaksi di Kasir dulu.</p>
            @endif
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-3"></th><th class="p-3">Bahan</th><th class="p-3">Stok</th>
                        <th class="p-3">Butuh besok</th><th class="p-3">Saran beli</th>
                        <th class="p-3">Estimasi biaya</th><th class="p-3">Status</th><th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $i)
                    <tr class="border-t">
                        <td class="p-3">
                            @if ($i['buy'] > 0)
                                <input type="checkbox" x-model="sel[{{ $i['id'] }}]" class="rounded border-gray-300">
                            @endif
                        </td>
                        <td class="p-3 font-medium">{{ $i['name'] }}</td>
                        <td class="p-3">{{ $i['stock'] + 0 }} {{ $i['unit'] }}</td>
                        <td class="p-3">{{ $i['need'] + 0 }} {{ $i['unit'] }}</td>
                        <td class="p-3 font-semibold">{{ $i['buy'] > 0 ? $i['buy'].' '.$i['unit'] : '-' }}</td>
                        <td class="p-3">{{ $i['buy'] > 0 ? 'Rp '.number_format($i['cost'], 0, ',', '.') : '-' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $i['status'] === 'kurang' ? 'bg-red-100 text-red-700' : ($i['status'] === 'tipis' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($i['status']) }}
                            </span>
                        </td>
                        <td class="p-3 text-right">
                            @if ($i['buy'] > 0)
                                <form method="POST" action="{{ route('restock.receive', $i['id']) }}">
                                    @csrf
                                    <input type="hidden" name="qty" value="{{ $i['buy'] }}">
                                    <button class="text-indigo-600 text-sm">Sudah dibeli</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">Belum ada bahan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white p-4 shadow sm:rounded-lg flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs text-gray-500">Daftar belanja terpilih</div>
                <div class="text-xl font-semibold" x-text="'Rp ' + total().toLocaleString('id-ID')"></div>
            </div>
            <button type="button" @click="copy()" class="px-4 py-2 border rounded-md text-sm"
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