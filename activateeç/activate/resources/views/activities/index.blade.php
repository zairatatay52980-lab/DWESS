<x-layout>
    <h2>Actividades</h2>
   
    <div id="container">
        @foreach ($activities as $activity)
            <div class="card">
                <h5 class="card-header">{{ $activity['title'] }}</h5>
                <div class="card-body">
                    <p class="card-text">Lugar: {{ $activity['location'] }}</p>
                    <p class="card-text">Fecha: {{ $activity['starts_at'] }}</p>
                    <a href="{{ route('activities.show',['id' => $activity['id']]) }}" class="btn btn-primary">Ver detalles</a>
                </div>
            </div>
        @endforeach
    </div>

    
            

</x-layout>


