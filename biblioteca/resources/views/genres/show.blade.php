<x-layout :title="'Genero: ' . $genre->name">
    <p><a href="{{ route('books.index') }}">Volver al inicio</a></p>

    <h1>Genero: {{ $genre->name }}</h1>

    @if($books->isEmptyI())
    <p>No se encuentras libros de este genero</p>
    @else
    <div class="card">
        @foreach ($books as $book)
            <x-book-card :book="$book" />
        @endforeach

    </div>
    @endif
</x-layout>