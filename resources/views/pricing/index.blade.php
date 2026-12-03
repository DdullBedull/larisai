<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Saran Harga & Promo</h2>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-gray-500">Target margin</span>
                @foreach ([40, 50, 60, 70] as $m)
                    <a href="{{ route('pricing.index', ['margin' => $m]) }}"
                       class="px-3 py-1 rounded-full border {{ $target === $m ? 'bg-gray-800 text-white' : 'bg-white text-gray-600' }}">{{ $m }}%</a>
                @endforeach
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
        @endif

        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-3">Menu</th><th class="p-3">Harga</th><th class="p-3">Modal</th>
                        <th class="p-3">Margin</th><th class="p-3">Terjual 30 hari</th>
                        <th class="p-3">Kategori</th><th class="p-3">Saran</th><th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($rows as $r)
                    <tr class="border-t align-top">
                        <td class="p-3 font-medium">{{ $r['name'] }}</td>
                        <td class="p-3">Rp {{ number_format($r['price'], 0, ',', '.') }}</td>
                        <td class="p-3">Rp {{ number_format($r['hpp'], 0, ',', '.') }}</td>
                        <td class="p-3 {{ $r['hpp'] > 0 && $r['margin'] < $target ? 'text-red-600 font-semibold' : '' }}">
                            {{ $r['hpp'] > 0 ? $r['margin'].'%' : '-' }}
                        </td>
                        <td class="p-3">
                            {{ $r['qty'] }} porsi
                            @if ($r['trend'] !== null)
                                <span class="{{ $r['trend'] >= 0 ? 'text-green-600' : 'text-red-600' }} text-xs">
                                    {{ $r['trend'] >= 0 ? '▲' : '▼' }}{{ abs($r['trend']) }}%
                                </span>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-xs rounded-full whitespace-nowrap
                                {{ ['Bintang' => 'bg-amber-100 text-amber-700', 'Andalan' => 'bg-blue-100 text-blue-700',
                                    'Potensi' => 'bg-emerald-100 text-emerald-700', 'Evaluasi' => 'bg-red-100 text-red-700'][$r['tag']] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $r['tag'] }}
                            </span>
                        </td>
                        <td class="p-3 text-gray-700 max-w-sm">{{ $r['advice'] }}</td>
                        <td class="p-3 text-right">
                            @if ($r['suggested'] && $r['suggested'] > $r['price'])
                                <form method="POST" action="{{ route('pricing.apply', $r['id']) }}">
                                    @csrf
                                    <input type="hidden" name="margin" value="{{ $target }}">
                                    <input type="hidden" name="price" value="{{ $r['suggested'] }}">
                                    <button class="text-indigo-600 text-sm whitespace-nowrap">
                                        Terapkan Rp {{ number_format($r['suggested'], 0, ',', '.') }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">Belum ada menu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white p-4 shadow sm:rounded-lg" x-data="promoAi({{ $target }})">
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-semibold">✦ Ide promo AI (Gemini)</h3>
                <button type="button" @click="ask()" :disabled="loading"
                        class="px-3 py-2 bg-amber-500 text-white rounded-md text-sm font-semibold disabled:opacity-50">
                    <span x-text="loading ? 'AI sedang berpikir...' : (ideas ? 'Minta ide lagi' : 'Minta ide promo')"></span>
                </button>
            </div>
            <p x-show="!ideas && !error && !loading" class="text-sm text-gray-400">
                AI membuat 3 ide promo dari data menu di atas, dengan diskon yang tetap aman untuk margin.
            </p>
            <p x-show="error" x-text="error" class="text-sm text-red-600"></p>
            <div x-show="ideas" x-text="ideas" class="text-sm leading-relaxed whitespace-pre-wrap"></div>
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