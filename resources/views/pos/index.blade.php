<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Kasir</h2></x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8" x-data="pos(@js($menus))">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="md:col-span-2 grid grid-cols-2 sm:grid-cols-3 gap-3 content-start">
                <template x-for="m in menus" :key="m.id">
                    <button type="button" @click="add(m)"
                            class="bg-white p-4 shadow rounded-lg text-left hover:ring-2 hover:ring-indigo-400">
                        <div class="font-semibold" x-text="m.name"></div>
                        <div class="text-sm text-gray-500" x-text="rp(m.price)"></div>
                    </button>
                </template>
                <p x-show="menus.length === 0" class="col-span-full text-gray-500">
                    Belum ada menu. Tambah dulu di halaman Menu.
                </p>
            </div>

            <div class="bg-white p-4 shadow rounded-lg h-fit">
                <h3 class="font-semibold mb-3">Pesanan</h3>
                <p x-show="cart.length === 0" class="text-sm text-gray-400">Klik menu untuk menambah.</p>

                <template x-for="l in cart" :key="l.id">
                    <div class="flex items-center justify-between py-2 border-b text-sm">
                        <div>
                            <div x-text="l.name" class="font-medium"></div>
                            <div x-text="rp(l.price * l.qty)" class="text-gray-500"></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="dec(l)" class="w-7 h-7 border rounded">-</button>
                            <span x-text="l.qty" class="w-5 text-center"></span>
                            <button type="button" @click="l.qty++" class="w-7 h-7 border rounded">+</button>
                        </div>
                    </div>
                </template>

                <div class="flex justify-between font-semibold mt-4">
                    <span>Total</span><span x-text="rp(total)"></span>
                </div>

                <p x-show="error" x-text="error" class="mt-3 text-sm text-red-600"></p>
                <p x-show="ok" x-text="ok" class="mt-3 text-sm text-green-700"></p>

                <button type="button" @click="pay()" :disabled="cart.length === 0 || loading"
                        class="mt-4 w-full py-3 bg-gray-800 text-white rounded-md font-semibold disabled:opacity-50">
                    Bayar
                </button>
            </div>
        </div>
    </div>

    <script>
        function pos(menus) {
            return {
                menus, cart: [], error: '', ok: '', loading: false,
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
                get total() { return this.cart.reduce((s, l) => s + l.price * l.qty, 0); },
                add(m) {
                    const l = this.cart.find(x => x.id === m.id);
                    if (l) l.qty++; else this.cart.push({ id: m.id, name: m.name, price: m.price, qty: 1 });
                    this.error = ''; this.ok = '';
                },
                dec(l) {
                    l.qty--;
                    if (l.qty <= 0) this.cart = this.cart.filter(x => x.id !== l.id);
                },
                async pay() {
                    this.loading = true; this.error = ''; this.ok = '';
                    const res = await fetch('{{ route('pos.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({ items: this.cart.map(l => ({ menu_id: l.id, qty: l.qty })) }),
                    });
                    const data = await res.json();
                    this.loading = false;
                    if (!res.ok) { this.error = data.message || 'Gagal menyimpan.'; return; }
                    this.ok = data.message + ' Total ' + this.rp(data.total);
                    this.cart = [];
                },
            };
        }
    </script>
</x-app-layout>