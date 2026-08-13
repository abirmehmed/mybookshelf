<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Bookshelf</h2>
            <a href="{{ route('books.create') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Book</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($books->count())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($books as $book)
                                <div class="border rounded-lg p-4 hover:shadow-md transition">
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="w-full h-48 object-cover rounded mb-3">
                                    @else
                                        <div class="w-full h-48 bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-400">No Cover</div>
                                    @endif
                                    <h3 class="font-bold text-lg">{{ $book->title }}</h3>
                                    <p class="text-sm text-gray-600">by {{ $book->author->name }}</p>
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        @foreach($book->categories as $cat)
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $cat->name }}</span>
                                        @endforeach
                                    </div>
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-xs font-medium px-2 py-1 rounded 
                                            {{ $book->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $book->status === 'reading' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $book->status === 'want_to_read' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                            {{ str_replace('_', ' ', $book->status) }}
                                        </span>
                                        @if($book->rating)
                                            <span class="text-yellow-500 text-sm">★ {{ $book->rating }}/5</span>
                                        @endif
                                    </div>
                                    <div class="mt-4 flex gap-2">
                                        <a href="{{ route('books.show', $book) }}" class="text-blue-600 text-sm hover:underline">View</a>
                                        <a href="{{ route('books.edit', $book) }}" class="text-gray-600 text-sm hover:underline">Edit</a>
                                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Delete this book?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 text-sm hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">{{ $books->links() }}</div>
                    @else
                        <p class="text-gray-500 text-center py-8">No books yet. <a href="{{ route('books.create') }}" class="text-red-600 hover:underline">Add your first book</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
