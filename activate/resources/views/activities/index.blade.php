
<x-layout title="Actividades">
    <h1>Listado de actividades</h1>

    <div>
        @foreach ($activities as $activity)
            <li>{{ $activity->title }} - {{ $activity->category->name }}</li>
        @endforeach
    </div>
</x-layout>
    