<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>
    <x-slot name="subheader">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</x-slot>

    <div x-data="dashboard()" x-init="init()">
        <!-- Status Banner -->
        <div x-show="lowCount > 0" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="mb-6 p-4 bg-red-50 border border-red-100 text-red-800 rounded-2xl flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <div class="font-bold">Perhatian: Stok Kritis</div>
                <div class="text-sm opacity-90"><span x-text="lowCount"></span> bahan hampir habis, segera lakukan belanja bahan.</div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="text-xs font-bold uppercase tracking-widest text-emerald-600 mb-2">Omzet Hari Ini</div>
                <div class="text-3xl font-black text-gray-900" x-text="rp(today.revenue)"></div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="text-xs font-bold uppercase tracking-widest text-emerald-600 mb-2">Transaksi</div>
                <div class="text-3xl font-black text-gray-900" x-text="today.count"></div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="text-xs font-bold uppercase tracking-widest text-emerald-600 mb-2">Stok Rendah</div>
                <div class="text-3xl font-black text-gray-900" x-text="lowCount"></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Stock Status -->
            <div class="lg:col-span-2">
                <h3 class="text-xl font-black text-gray-900 mb-4">Status Stok Bahan</h3>
                
                <div class="space-y-3">
                    <p x-show="ingredients.length === 0" class="text-sm text-gray-400 italic bg-gray-50 p-4 rounded-2xl text-center">Belum ada data bahan yang terdaftar.</p>
                    <template x-for="i in ingredients" :key="i.id">
                        <div class="bg-white p-4 rounded-2xl border border-gray-100 hover:border-emerald-200 transition-colors shadow-sm">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="font-bold text-gray-900 text-base" x-text="i.name"></div>
                                    <div class="text-xs font-bold text-gray-500 uppercase tracking-tighter" x-text="fmt(i.stock) + ' ' + i.unit + ' tersisa'"></div>
                                </div>
                                <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-lg transition-colors"
                                      :class="i.low ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700'"
                                      x-text="i.low ? 'Segera Belanja' : 'Aman'"></span>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden shadow-inner">
                                <div class="h-full rounded-full transition-all duration-1000"
                                     :class="i.low ? 'bg-red-400' : 'bg-emerald-400'"
                                     :style="'width:' + pct(i) + '%'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div>
                <h3 class="text-xl font-black text-gray-900 mb-4">Transaksi Terbaru</h3>
                
                <div class="space-y-3">
                    <p x-show="recent.length === 0" class="text-sm text-gray-400 italic text-center py-8">Belum ada transaksi.</p>
                    <template x-for="t in recent" :key="t.id">
                        <div class="p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:border-emerald-200 transition-colors">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest" x-text="t.time"></span>
                                <span class="text-sm font-bold text-gray-900" x-text="rp(t.total)"></span>
                            </div>
                            <div class="text-xs text-gray-600 font-medium line-clamp-1" x-text="t.items"></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        function dashboard() {
            return {
                ingredients: [], recent: [], today: { revenue: 0, count: 0 },
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
                fmt(n) { return Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 }); },
                init() {
                    this.loadData();
                },
                get lowCount() { return this.ingredients.filter(i => i.low).length; },
                pct(i) {
                    const cap = Math.max(i.min_stock * 3, 1);
                    return Math.min(100, Math.round(i.stock / cap * 100));
                },
                async loadData() {
                    try {
                        const r = await fetch('{{ route('live') }}', { headers: { 'Accept': 'application/json' } });
                        if (!r.ok) throw new Error();
                        const d = await r.json();
                        this.ingredients = d.ingredients;
                        this.recent = d.recent;
                        this.today = d.today;
                    } catch (e) {
                        // Silent fail - data shown as empty
                    }
                },
            };
        }
    </script>
</x-app-layout>