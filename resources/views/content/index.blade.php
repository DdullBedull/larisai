<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Konten Otomatis</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8" x-data="content(@js($menus))">
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Menu yang dipromosikan</label>
                    <select x-model="menuId" class="block mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <template x-for="m in menus" :key="m.id">
                            <option :value="m.id" x-text="m.name + ' (Rp ' + Number(m.price).toLocaleString('id-ID') + ')'"></option>
                        </template>
                    </select>
                    <p x-show="menus.length === 0" class="mt-1 text-sm text-gray-500">Belum ada menu. Tambah dulu di halaman Menu.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Platform</label>
                    <div class="flex gap-2">
                        <template x-for="p in ['Instagram', 'WhatsApp', 'TikTok']" :key="p">
                            <button type="button" @click="platform = p"
                                    :class="platform === p ? 'bg-gray-800 text-white' : 'bg-white text-gray-600'"
                                    class="px-3 py-1 rounded-full border text-sm" x-text="p"></button>
                        </template>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gaya bahasa</label>
                    <div class="flex gap-2">
                        <template x-for="t in ['Santai', 'Gaul', 'Formal']" :key="t">
                            <button type="button" @click="tone = t"
                                    :class="tone === t ? 'bg-gray-800 text-white' : 'bg-white text-gray-600'"
                                    class="px-3 py-1 rounded-full border text-sm" x-text="t"></button>
                        </template>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Info promo (opsional)</label>
                    <input type="text" x-model="note" maxlength="200" placeholder="contoh: beli 2 gratis 1, berlaku sampai Minggu"
                           class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                </div>
                
                <button type="button" @click="generate()" :disabled="loading || menus.length === 0"
                        class="w-full py-3 bg-amber-500 text-white rounded-xl font-semibold transition-all duration-200 disabled:opacity-50">
                    <span x-text="loading ? 'AI sedang menulis...' : '✦ Buat Konten'"></span>
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 shadow sm:rounded-lg">
        <h3 class="font-semibold mb-3">Hasil caption</h3>
        <p x-show="!caption && !error && !loading" class="text-sm text-gray-400">
            Hasilnya muncul di sini. Pilih menu lalu klik Buat Konten.
        </p>
        <p x-show="error" x-text="error" class="text-sm text-red-600"></p>
        <div x-show="caption">
            <div class="p-4 bg-gray-50 rounded-md whitespace-pre-wrap text-sm leading-relaxed" x-text="caption"></div>
            <div class="flex gap-2 mt-3">
                <button type="button" @click="copy()" class="px-3 py-2 border rounded-md text-sm"
                        x-text="copied ? 'Tersalin ✓' : 'Salin'"></button>
                <button type="button" @click="generate()" :disabled="loading"
                        class="px-3 py-2 border rounded-md text-sm disabled:opacity-50">
                    Buat ulang
                </button>
            </div>
        </div>
    </div>

    <script>
        function content(menus) {
            return {
                menus, menuId: menus.length ? menus[0].id : '',
                platform: 'Instagram', tone: 'Santai', note: '',
                caption: '', error: '', loading: false, copied: false,
                async generate() {
                    this.loading = true; this.error = ''; this.copied = false;
                    try {
                        const res = await fetch('{{ route('content.generate') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify({
                                menu_id: this.menuId, platform: this.platform,
                                tone: this.tone, note: this.note || null,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok) { this.error = data.message || 'Gagal membuat konten.'; this.caption = ''; }
                        else { this.caption = data.caption; }
                    } catch (e) {
                        this.error = 'Koneksi bermasalah, coba lagi.';
                    }
                    this.loading = false;
                },
                async copy() {
                    try { await navigator.clipboard.writeText(this.caption); this.copied = true; } catch (e) {}
                },
            };
        }
    </script>
</x-app-layout>