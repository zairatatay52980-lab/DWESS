<x-layout>
    <div class="card text-center">
        <div class="card-header">
            <h3>{{$activity['title']}}</h3>
        </div>
        <div class="card-body">
            <h5 class="card-title">Categoria: {{$activity['category']}}</h5>
            <p class="card-text">Lugar: {{$activity['location']}}</p>
            <p class="card-text">Fecha y hora: {{$activity['starts_at']}}</p>
            <a href="{{ route('activities.index') }}" class="btn btn-primary">Volver</a>
        </div>
        <div class="card-footer text-body-secondary">
            Capacidad: {{$activity['capacity']}} personas
        </div>
    </div>
</x-layout>