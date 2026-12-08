<x-layout :title="$book->title">
    <p><a href="{{ route('books.index') }}"> Volver a inicio</a></p>

    <h1>{{ $book->title }}</h1>

    <article>
        <ul>
            <li>
                <strong>Genero:</strong>
                <a href="{{ route('genres.show', ['genre' => $book->genre]) }}">
                    {{ $book->genre->name }}
                </a>
            </li>
            <li><strong>Sinopsis:</strong> {{ $book->synopsis }}</li>
            <li><strong>Autor:</strong>{{ $book->author}}</li>
            <li><strong>Año publicacion: </strong> {{ $book->year}}</li>
        </ul>
    </article>
</x-layout>