<x-app-layout>
    <x-slot name="header">Tambah Menu Baru</x-slot>
    <x-slot name="subheader">Tambahkan menu makanan atau minuman ke dalam sistem katalog kedai.</x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8">
            <form method="POST" action="{{ route('menus.store') }}">
                @include('menus._form', ['menu' => null, 'recipe' => []])
            </form>
        </div>
    </div>
</x-app-layout>