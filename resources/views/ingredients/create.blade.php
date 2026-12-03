<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Bahan</h2></x-slot>
    <div class="py-8 max-w-xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('ingredients.store') }}" class="bg-white p-6 shadow sm:rounded-lg">
            @include('ingredients._form', ['ingredient' => null])
        </form>
    </div>
</x-app-layout>