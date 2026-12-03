<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Analitik Penjualan</h2>
            <div class="flex gap-2 text-sm">
                @foreach ([7, 30] as $r)
                    <a href="{{ route('analytics.index', ['range' => $r]) }}"
                       class="px-3 py-1 rounded-full border {{ $range === $r ? 'bg-gray-800 text-white' : 'bg-white text-gray-600' }}">
                        {{ $r }} hari
                    </a>
                @endforeach
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (count($insights))
            <div class="bg-emerald-700 text-white p-4 sm:rounded-lg">
                <div class="text-xs font-semibold uppercase tracking-wide text-amber-300 mb-2">✦ Insight otomatis</div>
                <ul class="space-y-1 text-sm list-disc ps-5">
                    @foreach ($insights as $text)<li>{{ $text }}</li>@endforeach
                </ul>
            </div>
        @else
            <div class="bg-white p-6 shadow sm:rounded-lg text-center text-gray-500">
                Belum ada data penjualan di periode ini.
            </div>
        @endif

        <div class="bg-white p-4 shadow sm:rounded-lg" x-data="aiAdvice({{ $range }})">
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-semibold">✦ Saran AI (Gemini)</h3>
                <button type="button" @click="ask()" :disabled="loading || {{ $count }} === 0"
                        class="px-3 py-2 bg-amber-500 text-white rounded-md text-sm font-semibold disabled:opacity-50">
                    <span x-text="loading ? 'AI sedang menganalisis...' : (advice ? 'Analisis ulang' : 'Minta saran AI')"></span>
                </button>
            </div>
            <p x-show="!advice && !error && !loading" class="text-sm text-gray-400">
                Klik tombol untuk mendapat 3 saran praktis dari AI berdasarkan data penjualan periode ini.
            </p>
            <p x-show="error" x-text="error" class="text-sm text-red-600"></p>
            <div x-show="advice" x-text="advice" class="text-sm leading-relaxed whitespace-pre-wrap"></div>
        </div>

        <script>
            function aiAdvice(range) {
                return {
                    advice: '', error: '', loading: false,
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

        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white p-4 shadow sm:rounded-lg">
                <div class="text-xs text-gray-500">Total omzet</div>
                <div class="text-xl font-semibold">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white p-4 shadow sm:rounded-lg">
                <div class="text-xs text-gray-500">Transaksi</div>
                <div class="text-xl font-semibold">{{ $count }}</div>
            </div>
            <div class="bg-white p-4 shadow sm:rounded-lg">
                <div class="text-xs text-gray-500">Rata-rata per transaksi</div>
                <div class="text-xl font-semibold">Rp {{ number_format($avg, 0, ',', '.') }}</div>
            </div>
        </div>

        @php
            $maxRev = max($days->max('revenue'), 1);
            $maxHour = max($hours->max('trx'), 1);
            $maxQty = max($topMenus->max('qty') ?? 0, 1);
        @endphp

        <div class="bg-white p-4 shadow sm:rounded-lg">
            <h3 class="font-semibold mb-4">Omzet harian</h3>
            <div class="flex items-end gap-1 h-48">
                @foreach ($days as $d)
                    <div class="flex-1 h-full flex flex-col justify-end"
                         title="{{ $d['day'] }} {{ $d['label'] }}: Rp {{ number_format($d['revenue'], 0, ',', '.') }} ({{ $d['trx'] }} transaksi)">
                        <div class="rounded-t {{ $d['revenue'] > 0 && $d['revenue'] === $days->max('revenue') ? 'bg-amber-400' : 'bg-emerald-500' }}"
                             style="height: {{ round($d['revenue'] / $maxRev * 100) }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between text-xs text-gray-500 mt-1">
                <span>{{ $days->first()['label'] }}</span><span>{{ $days->last()['label'] }}</span>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white p-4 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-4">Menu terlaris</h3>
                @forelse ($topMenus as $m)
                    <div class="mb-3">
                        <div class="flex justify-between text-sm">
                            <span>{{ $m->menu_name }}</span>
                            <span class="text-gray-500">{{ $m->qty }} porsi · Rp {{ number_format($m->revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-2 bg-gray-200 rounded mt-1 overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded" style="width: {{ round($m->qty / $maxQty * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data.</p>
                @endforelse
            </div>

            <div class="bg-white p-4 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-4">Jam ramai (jumlah transaksi)</h3>
                <div class="flex items-end gap-1 h-32">
                    @foreach ($hours as $h)
                        <div class="flex-1 h-full flex flex-col justify-end"
                             title="{{ sprintf('%02d.00', $h['h']) }}: {{ $h['trx'] }} transaksi">
                            <div class="rounded-t {{ $h['trx'] > 0 && $h['trx'] >= $maxHour * 0.8 ? 'bg-amber-400' : 'bg-emerald-300' }}"
                                 style="height: {{ round($h['trx'] / $maxHour * 100) }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>00</span><span>06</span><span>12</span><span>18</span><span>23</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>