<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    private function activities(): array
    {
        return [
            1 => ['id' => 1, 'title' => 'Taller de Git y GitHub', 'category' => 'taller', 'location' => 'Aula 101', 'starts_at' => '2026-12-02 16:00', 'capacity' => 20],
            2 => ['id' => 2, 'title' => 'Charla: ciberseguridad para developers', 'category' => 'charla', 'location' => 'Salón de actos', 'starts_at' => '2026-12-05 11:00', 'capacity' => 120],
            3 => ['id' => 3, 'title' => 'Excursión al Museo de la Ciencia', 'category' => 'excursion', 'location' => 'Salida desde la entrada principal', 'starts_at' => '2026-12-12 09:00', 'capacity' => 45],
            4 => ['id' => 4, 'title' => 'Torneo de fútbol sala', 'category' => 'deporte', 'location' => 'Polideportivo', 'starts_at' => '2026-12-15 17:30', 'capacity' => 40],
            5 => ['id' => 5, 'title' => 'Taller de Docker desde cero', 'category' => 'taller', 'location' => 'Laboratorio 2', 'starts_at' => '2027-01-14 16:00', 'capacity' => 18],
        ];
    }

    public function index(Request $request){
        $activities = $this -> activities();

        return view('activities.index', ['activities' => $activities]);

    }
=======
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;


class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = Activity::with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->paginate(8)
            ->withQueryString();

        return view('activities.index', compact('activities'));
    }

    public function show(Activity $activity): View
    {
        $activity->load(['category', 'organizer', 'attendees']);   // eager loading a posteriori

        return view('activities.show', compact('activity'));
    }

    public function create():View{
        return view('activities.create',[
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse{
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:120'],
            'starts_at'=>['required', 'date', 'after:now'],
            'capacity'=> ['required', 'integer', 'min:1', 'max:500'],
            'categopry_id'=>['required', 'integer', 'exits:categories,id'],
        ], [
            'starts_at.after'=> 'La actividad tiene que programarse en el futuro',
        ], [
            'title'=> 'titulo',
            'description' => 'descripcion', 
            'location' => 'lugar',
            'starts_at' => 'fecha de inicio',
            'capacity' => 'plazas',
            'category_id' => 'categoria',
        ]);

        $organizer = User::where('email', 'demo@activate.test')->firstOrFail();

        $activity = $organozer->organizedActivities()->create($validated);

        return redirect()->route('activities.show', $activity)
        ->with('success', 'Actividad publicada');
    }

    public function destroy(Activity $activity): RedirectResponse{
        $activity->delete();
        return redirect()->route('activities.index')
            ->with('success', 'Actividad eliminada');
    }
    
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
}
