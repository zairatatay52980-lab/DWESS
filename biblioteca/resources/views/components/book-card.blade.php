@props(['book'])
<article {{ $attributes->merge(['class' => 'book-card']) }}>

    <header>
        <a href="{{ route('books.show', $book) }}">
            <h3>{{ $book->title }}</h3>
        </a>

        <p>{{ $book->author }}</p>
    </header>

    <small>
        {{ $book->genre->name }} · {{ $book->year }}
    </small>

</article>