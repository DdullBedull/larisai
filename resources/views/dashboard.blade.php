<x-app-layout>
    <x-slot name="header">Dashboard Live</x-slot>
    <x-slot name="subheader">Pantau stok bahan dan transaksi kedai kamu secara real-time.</x-slot>

    <div x-data="live()" x-init="start()">
        <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-emerald-600 mb-6 bg-emerald-50 w-fit px-3 py-1.5 rounded-lg border border-emerald-100">
            <span class="w-2 h-2 rounded-full shadow-[0_0_8px_rgba(16,185,129,0.5)]" :class="online ? 'bg-emerald-500 animate-pulse' : 'bg-red-500'"></span>
            <span x-text="online ? 'Sistem Aktif • ' + updated : 'Koneksi terputus, mencoba lagi...'"></span>
        </div>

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

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl border border-emerald-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600 mb-2">Omzet Hari Ini</div>
                <div class="text-4xl font-black text-emerald-950 group-hover:text-amber-500 transition-colors" x-text="rp(today.revenue)"></div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-emerald-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600 mb-2">Total Transaksi</div>
                <div class="text-4xl font-black text-emerald-950" x-text="today.count"></div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xl font-black text-emerald-950 tracking-tight">Status Stok Bahan</h3>
                    <div class="text-xs font-bold text-emerald-600 uppercase tracking-widest bg-emerald-50 px-2 py-1 rounded">Live Monitor</div>
                </div>
                
                <div class="grid gap-4">
                    <p x-show="ingredients.length === 0" class="text-sm text-emerald-400 italic bg-emerald-50 p-4 rounded-2xl text-center">Belum ada data bahan yang terdaftar.</p>
                    <template x-for="i in ingredients" :key="i.id">
                        <div class="bg-white p-5 rounded-2xl border border-emerald-50 hover:border-emerald-200 transition-colors shadow-sm">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="font-bold text-emerald-950 text-lg" x-text="i.name"></div>
                                    <div class="text-xs font-bold text-emerald-600 uppercase tracking-tighter" x-text="fmt(i.stock) + ' ' + i.unit + ' tersisa'"></div>
                                </div>
                                <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-lg transition-colors"
                                      :class="i.low ? 'bg-red-100 text-red-700 shadow-[0_0_10px_rgba(239,68,68,0.1)]' : 'bg-emerald-100 text-emerald-700'"
                                      x-text="i.low ? 'Segera Belanja' : 'Aman'"></span>
                            </div>
                            <div class="h-3 bg-emerald-50 rounded-full overflow-hidden shadow-inner p-0.5">
                                <div class="h-full rounded-full transition-all duration-1000 shadow-sm"
                                     :class="i.low ? 'bg-gradient-to-r from-red-400 to-red-500' : 'bg-gradient-to-r from-emerald-400 to-emerald-500'"
                                     :style="'width:' + pct(i) + '%'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-black text-emerald-950 tracking-tight">Transaksi Terbaru</h3>
                    <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <p x-show="recent.length === 0" class="text-sm text-emerald-400 italic text-center py-8">Belum ada transaksi.</p>
                    <template x-for="t in recent" :key="t.id">
                        <div class="p-4 bg-white rounded-2xl border border-emerald-50 shadow-sm hover:border-amber-100 transition-colors">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest" x-text="t.time"></span>
                                <span class="text-sm font-black text-emerald-950" x-text="rp(t.total)"></span>
                            </div>
                            <div class="text-xs text-emerald-800/70 font-medium line-clamp-1" x-text="t.items"></div>
                        </div>
                    </template>
                </div>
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