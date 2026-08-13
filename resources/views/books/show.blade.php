<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $book->title }}</h2>
    </x-slot>
    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <p class="text-gray-600">by {{ $book->author->name }}</p>
            <p class="mt-4">{{ $book->description }}</p>
            <div class="mt-4">
                <a href="{{ route('books.index') }}" class="text-blue-600 hover:underline">&larr; Back to shelf</a>
            </div>
        </div>
    </div>
</x-app-layout>
