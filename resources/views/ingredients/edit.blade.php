<x-app-layout>
    <x-slot name="header">Edit Bahan</x-slot>
    <x-slot name="subheader">Perbarui data bahan dan batas stok minimum.</x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8">
            <form method="POST" action="{{ route('ingredients.update', $ingredient) }}">
                @method('PUT')
                @include('ingredients._form', ['ingredient' => $ingredient])
            </form>
        </div>
    </div>
</x-app-layout>