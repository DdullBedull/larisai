<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">Saran Harga & Promo</h2>
    </x-slot>
    <x-slot name="subheader">
        Optimalkan margin harga untuk semua menu kedai kamu.
    </x-slot>

    <div class="space-y-6">
        @if (session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('status') }}</span>
            </div>
        @endif

        <div class="flex items-center justify-between flex-wrap gap-4">
            <h3 class="text-xl font-bold text-gray-900">Analisis Harga</h3>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">Target margin:</span>
                @foreach ([40, 50, 60, 70] as $m)
                    <a href="{{ route('pricing.index', ['margin' => $m]) }}" class="px-3 py-1 rounded-full text-xs font-bold transition-all"
                       :class="{{ $target === $m ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $m }}%
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-6 py-4">Menu</th>
                            <th class="px-6 py-4">Harga Jual</th>
                            <th class="px-6 py-4">Modal</th>
                            <th class="px-6 py-4">Margin</th>
                            <th class="px-6 py-4">Terjual 30 hari</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Rekomendasi</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($rows as $r)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $r['name'] }}</td>
                                <td class="px-6 py-4 font-semibold text-emerald-700">Rp {{ number_format($r['price'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-gray-600">Rp {{ number_format($r['hpp'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @if ($r['hpp'] > 0 && $r['margin'] < $target)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                            {{ $r['margin'] }}%
                                        </span>
                                    @elseif ($r['hpp'] > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                            {{ $r['margin'] }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $r['qty'] }} porsi
                                    @if ($r['trend'] !== null)
                                        <span class="ml-1 text-xs {{ $r['trend'] >= 0 ? 'text-green-600' : 'text-rose-600' }}">
                                            {{ $r['trend'] >= 0 ? '▲' : '▼' }} {{ abs($r['trend']) }}%
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                        @if ($r['tag'] === 'Bintang') bg-amber-100 text-amber-700
                                        @elseif ($r['tag'] === 'Andalan') bg-blue-100 text-blue-700
                                        @elseif ($r['tag'] === 'Potensi') bg-emerald-100 text-emerald-700
                                        @else bg-rose-100 text-rose-700 @endif">
                                        {{ $r['tag'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 max-w-xs">{{ Str::limit($r['advice'], 60) }}</td>
                                <td class="px-6 py-4 text-right">
                                    @if ($r['suggested'] && $r['suggested'] > $r['price'])
                                        <form method="POST" action="{{ route('pricing.apply', $r['id']) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="margin" value="{{ $target }}">
                                            <input type="hidden" name="price" value="{{ $r['suggested'] }}">
                                            <button class="text-emerald-600 font-bold text-sm hover:text-emerald-800 transition-colors">
                                                Terapkan Rp {{ number_format($r['suggested'], 0, ',', '.') }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-400 italic">
                                    Belum ada menu yang dapat dianalisis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-900">✦ Ide Promo AI</h3>
                <button type="button" @click="ask()" :disabled="loading"
                        class="px-4 py-2 rounded-xl text-sm font-bold text-white transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="loading ? 'bg-amber-500 cursor-wait' : 'bg-amber-500 hover:bg-amber-600'">
                    <span x-text="loading ? 'AI sedang berpikir...' : 'Minta ide promo'"></span>
                </button>
            </div>
            <p x-show="!ideas && !error && !loading" class="text-sm text-gray-400 mb-4">
                AI membuat 3 ide promo dari data menu di atas, dengan diskon yang tetap aman untuk margin.
            </p>
            <p x-show="error" x-text="error" class="text-sm text-rose-600 mb-4"></p>
            <div x-show="ideas" x-text="ideas" class="text-sm leading-relaxed bg-gray-50 p-4 rounded-2xl whitespace-pre-wrap"></div>
        </div>
    </div>

    <script>
        function promoAi(margin) {
            return {
                ideas: '', error: '', loading: false,
                async ask() {
                    this.loading = true; this.error = '';
                    try {
                        const res = await fetch('{{ route('pricing.ai') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify({ margin }),
                        });
                        const data = await res.json();
                        if (!res.ok) { this.error = data.message || 'Gagal meminta ide.'; this.ideas = ''; }
                        else { this.ideas = data.ideas; }
                    } catch (e) {
                        this.error = 'Koneksi bermasalah, coba lagi.';
                    }
                    this.loading = false;
                },
            };
        }
    </script>
</x-app-layout>