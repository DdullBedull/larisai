<div {{ $attributes->merge(['class' => 'relative']) }}>
    <div class="relative w-full max-w-md mx-auto rounded-2xl bg-white shadow-2xl p-6 border border-emerald-50">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold text-emerald-950 text-sm uppercase tracking-wider">Omzet Hari Ini</h3>
                <div class="text-3xl font-extrabold text-emerald-900 mt-1">Rp 4.250.000</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600 shadow-inner">
                @include('components.icons.trending-up')
            </div>
        </div>

        <div class="mb-6">
            <div class="text-xs font-bold text-emerald-600 mb-3 flex items-center gap-2">
                @include('components.icons.chart')
                Trend 7 hari terakhir
            </div>
            <div class="flex items-end gap-1.5 h-20">
                @foreach([40, 60, 80, 95, 75, 65, 50] as $h)
                    <div class="flex-1 rounded-t-md transition-all duration-500 hover:opacity-80 {{ $h > 80 ? 'bg-amber-400' : 'bg-emerald-200' }}" style="height: {{ $h }}%"></div>
                @endforeach
            </div>
        </div>

        <div>
            <div class="text-xs font-bold text-emerald-600 mb-3 flex items-center gap-2">
                @include('components.icons.edit')
                Stok Bahan Kritis
            </div>
            <div class="space-y-3">
                <div class="flex items-center">
                    <div class="w-24 text-xs font-medium text-emerald-800">Kopi Arabica</div>
                    <div class="flex-1 h-2 bg-emerald-50 rounded-full overflow-hidden mx-3 shadow-inner">
                        <div class="h-full bg-amber-500 rounded-full" style="width: 75%"></div>
                    </div>
                    <div class="text-xs font-bold text-emerald-900">75%</div>
                </div>
                <div class="flex items-center">
                    <div class="w-24 text-xs font-medium text-emerald-800">Susu UHT</div>
                    <div class="flex-1 h-2 bg-emerald-50 rounded-full overflow-hidden mx-3 shadow-inner">
                        <div class="h-full bg-red-400 rounded-full animate-pulse" style="width: 30%"></div>
                    </div>
                    <div class="text-xs font-bold text-emerald-900">30%</div>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-emerald-50">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-900 text-white text-[10px] font-bold uppercase tracking-widest shadow-lg">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                Saran AI Aktif
            </span>
        </div>
    </div>

    <!-- Floating badges -->
    <div class="absolute -top-6 -right-6 float bg-white p-3 rounded-2xl shadow-xl border border-emerald-50 flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
            @include('components.icons.badge')
        </div>
        <div>
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-tighter">Terlaris</div>
            <div class="text-xs font-bold text-emerald-950">Kopi Susu</div>
        </div>
    </div>
    
    <div class="absolute -bottom-6 -left-6 float bg-emerald-900 p-3 rounded-2xl shadow-xl border border-emerald-800 flex items-center gap-3" style="animation-delay: 1.5s">
        <div class="w-8 h-8 rounded-full bg-emerald-800 flex items-center justify-center text-amber-400">
            @include('components.icons.zap')
        </div>
        <div>
            <div class="text-[10px] font-bold text-emerald-100/60 uppercase tracking-tighter">Optimizer</div>
            <div class="text-xs font-bold text-white">Profit +12%</div>
        </div>
    </div>
</div>