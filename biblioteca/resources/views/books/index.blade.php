<x-layout title="Libros">
    <h1>Proximos libros</h1>

    <div class="cards">
        @foreach ($books as $book)
            <x-book-card :book="$book" />
        @endforeach
    </div>
</x-layout>