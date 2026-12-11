<x-app-layout>
    <x-slot name="header">Edit Menu</x-slot>
    <x-slot name="subheader">Perbarui detail menu dan komposisi resepnya.</x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8">
            <form method="POST" action="{{ route('menus.update', $menu) }}">
                @method('PUT')
                @include('menus._form')
            </form>
        </div>
    </div>
</x-app-layout>