<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Bahan</h2></x-slot>
    <div class="py-8 max-w-xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('ingredients.update', $ingredient) }}" class="bg-white p-6 shadow sm:rounded-lg">
            @method('PUT')
            @include('ingredients._form')
        </form>
    </div>
</x-app-layout>