<nav>
    <ul>
        <li><a href="{{ route('home')}}"><strong>{{ config('app.name')}}</strong></a></li>
    </ul>
    <ul>
        <li>
            <a href="{{route('home')}}"
                @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
        </li>
        <li>
            <a href="{{ route('books.index')}}"
                @if (request()->routeIs('books.*')) aria-current="page" @endif>Libros
                
            </a>
        </li>
        <li>
            <a href="{{ route('about') }}"
                @if (request()->routeIs('about')) aria-current="page" @endif></a>
        </li>
    </ul>
</nav>