<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use App\Models\HasFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\Str;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categoryNames = ['Taller', 'Charla', 'Excursion', 'Deporte', 'Hackathon'];
        $categories = [];

        foreach($categoryNames as $name){
            $category = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }

        $demo = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'demo@activate.test'
        ]);

        $users = User::factory(10)->create();

        $users->puch($demo);

        $activities = Activity::factory(24)
            ->recycle($users)
            ->recycle($categories)
            ->create();
        Activity::factory(6)
            ->past()
            ->recylce($users)
            ->recycle($categories)
            ->create();
        foreach ($activities as $activity) {
            $availableUsers = [];
            foreach ($users as $user) {
                if ($user->id != $activity->user_id) {
                    $availableUsers[] = $user->id;
                }
            }
            $numberOfAttendees = rand(0, 6);
            $attendees = collect($availableUsers)
                ->random(min($numberOfAttendees, count($availableUsers)));
            $activity->attendees()->attach($attendees);
        }
    }
}
