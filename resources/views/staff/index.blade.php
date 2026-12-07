<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Staf</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- form tambah staf --}}
            <div class="bg-white shadow-sm sm:rounded-xl p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Tambah akun staf</h3>

                <form method="POST" action="{{ route('staff.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Role</label>
                        <select name="role" required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="kasir" @selected(old('role') === 'kasir')>Kasir (hanya halaman kasir)</option>
                            <option value="gudang" @selected(old('role') === 'gudang')>Staf Gudang (bahan, stok, restock)</option>
                        </select>
                        @error('role') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Password (min. 8 karakter)</label>
                        <input type="text" name="password" required minlength="8"
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <button class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                            Buat akun
                        </button>
                    </div>
                </form>
            </div>

            {{-- daftar staf --}}
            <div class="bg-white shadow-sm sm:rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nama</th>
                            <th class="px-6 py-3 font-medium">Email</th>
                            <th class="px-6 py-3 font-medium">Role</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($staff as $s)
                            <tr>
                                <td class="px-6 py-3 text-gray-800">{{ $s->name }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $s->email }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $s->role === 'kasir' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">
                                        {{ $s->role === 'kasir' ? 'Kasir' : 'Staf Gudang' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('staff.destroy', $s) }}"
                                          onsubmit="return confirm('Hapus akun {{ $s->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                    Belum ada staf. Tambahkan akun kasir atau gudang di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>