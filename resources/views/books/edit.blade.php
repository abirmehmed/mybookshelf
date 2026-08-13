<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Book</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <p>Edit form goes here. Copy create.blade.php and adjust for now.</p>
            <a href="{{ route('books.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
        </div>
    </div>
</x-app-layout>
