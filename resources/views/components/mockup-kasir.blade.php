<div {{ $attributes->merge(['class' => 'relative']) }}>
    <div class="w-full max-w-sm mx-auto rounded-3xl bg-white shadow-2xl border border-emerald-100 overflow-hidden">
        <div class="bg-emerald-900 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2 text-white">
                <div class="w-6 h-6 rounded bg-amber-400 flex items-center justify-center text-emerald-900">
                    @include('components.icons.pen')
                </div>
                <h4 class="font-bold text-sm tracking-tight">Kasir LarisAI</h4>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Online</span>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                <div class="flex items-center justify-between bg-emerald-50/50 rounded-xl p-3 border border-emerald-100/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-emerald-800">
                            @include('components.icons.smile')
                        </div>
                        <div>
                            <div class="text-sm font-bold text-emerald-950">Kopi Susu Gula Aren</div>
                            <div class="text-[10px] font-bold text-emerald-600">Quantity: 2x</div>
                        </div>
                    </div>
                    <div class="text-sm font-bold text-emerald-900">Rp 36k</div>
                </div>
                <div class="flex items-center justify-between bg-emerald-50/50 rounded-xl p-3 border border-emerald-100/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-emerald-800">
                            @include('components.icons.circle')
                        </div>
                        <div>
                            <div class="text-sm font-bold text-emerald-950">Matcha Latte Cream</div>
                            <div class="text-[10px] font-bold text-emerald-600">Quantity: 1x</div>
                        </div>
                    </div>
                    <div class="text-sm font-bold text-emerald-900">Rp 22k</div>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-dashed border-emerald-200">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-medium text-emerald-600">Subtotal</span>
                    <span class="text-xs font-bold text-emerald-900">Rp 58.000</span>
                </div>
                <div class="flex justify-between items-center text-emerald-950">
                    <span class="text-sm font-bold">Total Pembayaran</span>
                    <span class="text-xl font-black">Rp 58.000</span>
                </div>
            </div>
        </div>
        <div class="px-6 pb-6">
            <button class="w-full py-4 bg-amber-400 text-emerald-950 font-black rounded-2xl text-sm uppercase tracking-widest shadow-lg shadow-amber-200 hover:shadow-xl hover:bg-amber-500 transition-all">
                Proses Bayar
            </button>
        </div>
    </div>

    <!-- Notification badge -->
    <div class="absolute -top-4 -right-4 bg-emerald-900 text-white p-3 rounded-2xl shadow-xl border border-emerald-800 animate-bounce">
        <div class="flex items-center gap-2">
            <div class="text-amber-400">@include('components.icons.badge')</div>
            <div class="text-[10px] font-bold uppercase tracking-tight">Stok -3 Terupdate</div>
        </div>
    </div>
</div>