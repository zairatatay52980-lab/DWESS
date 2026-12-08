<x-layout title="Inicio">
    <hgroup>
        <h1>Bienvenido a {{ config('app.name') }}</h1>
        <p>Muchos libros, sumergete en la lectura y viaja a distintas ciudades, paises o universos</p>
    </hgroup>

    <h2>Libritos</h2>

    <div class="cards">
        @foreach ($books as $book)
            <x-book-card :book="$book" class="book-card--featured" />
        @endforeach
    </div>

    <p><a href="{{ route('books.index')}}" role="button">Ver todos los libros</a></p>
</x-layout>