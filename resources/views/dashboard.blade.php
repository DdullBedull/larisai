<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Dashboard Live</h2></x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8" x-data="live()" x-init="start()">
        <div class="flex items-center gap-2 text-xs text-gray-500 mb-4">
            <span class="w-2 h-2 rounded-full" :class="online ? 'bg-green-500 animate-pulse' : 'bg-red-500'"></span>
            <span x-text="online ? 'Live, diperbarui ' + updated : 'Koneksi terputus, mencoba lagi...'"></span>
        </div>

        <div x-show="lowCount > 0" class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            ⚠ <span x-text="lowCount"></span> bahan hampir habis, segera belanja.
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 shadow sm:rounded-lg">
                <div class="text-xs text-gray-500">Omzet hari ini</div>
                <div class="text-2xl font-semibold" x-text="rp(today.revenue)"></div>
            </div>
            <div class="bg-white p-4 shadow sm:rounded-lg">
                <div class="text-xs text-gray-500">Transaksi hari ini</div>
                <div class="text-2xl font-semibold" x-text="today.count"></div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white shadow sm:rounded-lg p-4">
                <h3 class="font-semibold mb-3">Stok bahan</h3>
                <p x-show="ingredients.length === 0" class="text-sm text-gray-400">Belum ada bahan.</p>
                <template x-for="i in ingredients" :key="i.id">
                    <div class="py-3 border-b">
                        <div class="flex justify-between text-sm">
                            <span class="font-medium" x-text="i.name"></span>
                            <span>
                                <span x-text="fmt(i.stock) + ' ' + i.unit"></span>
                                <span class="ms-2 px-2 py-0.5 text-xs rounded-full"
                                      :class="i.low ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'"
                                      x-text="i.low ? 'Hampir habis' : 'Aman'"></span>
                            </span>
                        </div>
                        <div class="h-2 bg-gray-200 rounded mt-2 overflow-hidden">
                            <div class="h-full rounded transition-all duration-500"
                                 :class="i.low ? 'bg-red-500' : 'bg-green-500'"
                                 :style="'width:' + pct(i) + '%'"></div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-4 h-fit">
                <h3 class="font-semibold mb-3">Transaksi terbaru</h3>
                <p x-show="recent.length === 0" class="text-sm text-gray-400">Belum ada transaksi.</p>
                <template x-for="t in recent" :key="t.id">
                    <div class="py-2 border-b text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500" x-text="t.time"></span>
                            <span class="font-medium" x-text="rp(t.total)"></span>
                        </div>
                        <div class="text-gray-600" x-text="t.items"></div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        function live() {
            return {
                ingredients: [], recent: [], today: { revenue: 0, count: 0 },
                online: true, updated: '-',
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
                fmt(n) { return Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 }); },
                get lowCount() { return this.ingredients.filter(i => i.low).length; },
                pct(i) {
                    const cap = Math.max(i.min_stock * 3, 1);
                    return Math.min(100, Math.round(i.stock / cap * 100));
                },
                async load() {
                    try {
                        const r = await fetch('{{ route('live') }}', { headers: { 'Accept': 'application/json' } });
                        if (!r.ok) throw new Error();
                        const d = await r.json();
                        this.ingredients = d.ingredients;
                        this.recent = d.recent;
                        this.today = d.today;
                        this.online = true;
                        this.updated = new Date().toLocaleTimeString('id-ID');
                    } catch (e) {
                        this.online = false;
                    }
                },
                start() {
                    this.load();
                    setInterval(() => this.load(), 3000);
                },
            };
        }
    </script>
</x-app-layout>