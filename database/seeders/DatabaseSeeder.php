<?php

namespace Database\Seeders;

use App\Models\Trainer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $maria = Trainer::create(['name' => 'Maria Borg', 'speciality' => 'Yoga', 'email' => 'maria@example.com']);
        $luke = Trainer::create(['name' => 'Luke Vella', 'speciality' => 'Spin', 'email' => 'luke@example.com']);

        $yoga = $maria->gymClasses()->create([
            'title' => 'Morning Yoga',
            'description' => 'A gentle start to the day.',
            'starts_at' => now()->addDays(3)->setTime(7, 0),
            'capacity' => 12,
            'price' => 8,
        ]);

        $luke->gymClasses()->create([
            'title' => 'Spin Express',
            'starts_at' => now()->addDays(4)->setTime(18, 0),
            'capacity' => 2,
            'price' => 10,
        ]);

        $yoga->bookings()->create(['member_name' => 'Anna Camilleri', 'member_email' => 'anna@example.com']);
    }
}