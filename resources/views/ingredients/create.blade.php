<x-app-layout>
    <x-slot name="header">Tambah Bahan</x-slot>
    <x-slot name="subheader">Daftarkan bahan baru dan pantau harga jual per satuan.</x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8">
            <form method="POST" action="{{ route('ingredients.store') }}">
                @include('ingredients._form', ['ingredient' => null])
            </form>
        </div>
    </div>
</x-app-layout>