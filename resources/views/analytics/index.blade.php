<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">Analitik Penjualan</h2>
    </x-slot>
    <x-slot name="subheader">
        Laporan performa untuk {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}.
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <h3 class="text-xl font-bold text-gray-900">Rentang Waktu</h3>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Pilih rentang:</span>
                    @foreach ([7, 30] as $r)
                        <a href="{{ route('analytics.index', ['range' => $r]) }}" class="px-3 py-1 rounded-full text-xs font-bold transition-all"
                           :class="{{ $range === $r ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $r }} hari
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if (count($insights))
            <div class="bg-emerald-700 text-white p-6 rounded-2xl">
                <div class="text-xs font-semibold uppercase tracking-wider text-amber-200 mb-2">✦ Insight otomatis</div>
                <ul class="space-y-1 text-sm list-disc ps-5">
                    @foreach ($insights as $text)<li>{{ $text }}</li>@endforeach
                </ul>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center text-gray-400">
                Belum ada data penjualan di periode ini.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" x-data="aiAdvice({{ $count }}, {{ $range }})">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-900">✦ Saran AI</h3>
                <button type="button" @click="ask()" :disabled="loading || {{ $count }} === 0"
                        class="px-4 py-2 rounded-xl text-sm font-bold text-white transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="loading ? 'bg-amber-500 cursor-wait' : 'bg-amber-500 hover:bg-amber-600'">
                    <span x-text="loading ? 'AI sedang menganalisis...' : (advice ? 'Analisis ulang' : 'Minta saran AI')"></span>
                </button>
            </div>
            <p x-show="!advice && !error && !loading" class="text-sm text-gray-500 mb-4">
                Klik tombol untuk mendapat 3 saran praktis dari AI berdasarkan data penjualan.
            </p>
            <p x-show="error" x-text="error" class="text-sm text-rose-600 mb-4"></p>
            <div x-show="advice" x-text="advice" class="text-sm leading-relaxed bg-gray-50 p-4 rounded-2xl whitespace-pre-wrap"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1">Total Omzet</div>
                <div class="text-2xl font-black text-gray-900">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1">Transaksi</div>
                <div class="text-2xl font-black text-gray-900">{{ $count }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1">Rata-rata/Transaksi</div>
                <div class="text-2xl font-black text-gray-900">Rp {{ number_format($avg, 0, ',', '.') }}</div>
            </div>
        </div>

        @php
            $maxRev = max($days->max('revenue'), 1);
            $maxHour = max($hours->max('trx'), 1);
            $maxQty = max($topMenus->max('qty') ?? 0, 1);
        @endphp

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Omzet Harian</h3>
            <div class="flex items-end gap-1 h-48">
                @foreach ($days as $d)
                    <div class="flex-1 h-full flex flex-col justify-end"
                         title="{{ $d['day'] }} {{ $d['label'] }}: Rp {{ number_format($d['revenue'], 0, ',', '.') }} ({{ $d['trx'] }} transaksi)">
                        <div class="rounded-t {{ $d['revenue'] > 0 && $d['revenue'] === $days->max('revenue') ? 'bg-amber-400' : 'bg-emerald-500' }}"
                             style="height: {{ round($d['revenue'] / $maxRev * 100) }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between text-xs text-gray-500 mt-2">
                <span>{{ $days->first()['label'] }}</span><span>{{ $days->last()['label'] }}</span>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Menu Terlaris</h3>
                @forelse ($topMenus as $m)
                    <div class="mb-3">
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-gray-900">{{ $m->menu_name }}</span>
                            <span class="text-gray-500">{{ $m->qty }} porsi · Rp {{ number_format($m->revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-2 bg-gray-200 rounded-full mt-2 overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ round($m->qty / $maxQty * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Jam Ramai (Transaksi)</h3>
                <div class="flex items-end gap-1 h-32">
                    @foreach ($hours as $h)
                        <div class="flex-1 h-full flex flex-col justify-end"
                             title="{{ sprintf('%02d.00', $h['h']) }}: {{ $h['trx'] }} transaksi">
                            <div class="rounded-t {{ $h['trx'] > 0 && $h['trx'] >= $maxHour * 0.8 ? 'bg-amber-400' : 'bg-emerald-300' }}"
                                 style="height: {{ round($h['trx'] / $maxHour * 100) }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-2">
                    <span>00</span><span>06</span><span>12</span><span>18</span><span>23</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function aiAdvice(txnCount, range) {
            return {
                advice: '', error: '', loading: false, count: txnCount,
                async ask() {
                    this.loading = true; this.error = '';
                    try {
                        const res = await fetch('{{ route('analytics.ai') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify({ range }),
                        });
                        const data = await res.json();
                        if (!res.ok) { this.error = data.message || 'Gagal meminta saran.'; this.advice = ''; }
                        else { this.advice = data.advice; }
                    } catch (e) {
                        this.error = 'Koneksi bermasalah, coba lagi.';
                    }
                    this.loading = false;
                },
            };
        }
    </script>
</x-app-layout>