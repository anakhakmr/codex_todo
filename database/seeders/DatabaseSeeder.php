<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Task::query()->delete();

        Task::insert([
            [
                'title' => 'Review morning correspondence',
                'notes' => 'Clear the inbox and respond to pending approvals.',
                'category' => 'work',
                'priority' => 'medium',
                'is_completed' => true,
                'due_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Prepare quarterly report draft',
                'notes' => 'Focus on Q1 highlights and KPIs.',
                'category' => 'work',
                'priority' => 'high',
                'is_completed' => false,
                'due_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Evening walk in the park',
                'notes' => 'Aim for at least thirty minutes outdoors.',
                'category' => 'health',
                'priority' => 'low',
                'is_completed' => false,
                'due_date' => now()->addDay()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Call with the design team at 3pm',
                'notes' => 'Align on dashboard polish and next review.',
                'category' => 'work',
                'priority' => 'high',
                'is_completed' => false,
                'due_date' => now()->addDay()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Read 30 pages of current book',
                'notes' => 'Use the evening wind-down slot.',
                'category' => 'personal',
                'priority' => 'low',
                'is_completed' => false,
                'due_date' => now()->addWeek()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
