<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nilai;
use App\Models\User;
use Carbon\Carbon;

class NilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first(); // Assign to the first user
        if (!$user) {
            $user = User::factory()->create();
        }

        // Today's data (Variable hourly distribution)
        $today = Carbon::today();
        $this->createData($user->id, $today->copy()->setHour(8), 10);
        $this->createData($user->id, $today->copy()->setHour(10), 25);
        $this->createData($user->id, $today->copy()->setHour(12), 40);
        $this->createData($user->id, $today->copy()->setHour(14), 35);
        $this->createData($user->id, $today->copy()->setHour(16), 50);
        $this->createData($user->id, $today->copy()->setHour(18), 45);
        $this->createData($user->id, $today->copy()->setHour(20), 60);

        // Yesterday's data
        $yesterday = Carbon::yesterday();
        $this->createData($user->id, $yesterday->copy()->setHour(8), 15);
        $this->createData($user->id, $yesterday->copy()->setHour(10), 20);
        $this->createData($user->id, $yesterday->copy()->setHour(12), 30);
        $this->createData($user->id, $yesterday->copy()->setHour(14), 25);
        $this->createData($user->id, $yesterday->copy()->setHour(16), 40);
        $this->createData($user->id, $yesterday->copy()->setHour(18), 35);
        $this->createData($user->id, $yesterday->copy()->setHour(20), 50);

        // This Month's data
        $this->createMonthlyData($user->id, Carbon::now(), [154, 184, 175, 203, 210, 231, 240, 278, 252, 312, 320, 374]);

        // Last Month's data
        $this->createMonthlyData($user->id, Carbon::now()->subMonth(), [140, 160, 190, 180, 220, 200, 250, 230, 290, 280, 310, 330]);
    }

    private function createData($userId, $timestamp, $count)
    {
        $subjects = ['Math', 'Science', 'English', 'Art', 'History'];
        for ($i = 0; $i < $count; $i++) {
            Nilai::create([
                'user_id' => $userId,
                'student_name' => 'Student ' . rand(1, 100),
                'subject' => $subjects[array_rand($subjects)],
                'score' => rand(60, 100),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }

    private function createMonthlyData($userId, $date, $counts)
    {
        // Distribute counts across the month accurately? 
        // For monthly chart, we usually group by day or week, but here the chart shows generic trend points.
        // Let's just create some random entries on different days of the month to match the total count roughly if needed, 
        // but for now, the chart in dashboard probably blindly renders the array. 
        // OPTIMIZATION: The dashboard chart shows a line with 12 points (Jan-Dec).
        // Wait, the chart in dashboard showed "Jan, Feb, Mar..." which implies aggregate data per month.
        // But the user request was "This Month vs Last Month".
        // If it's "This Month vs Last Month", the x-axis should be Days (1-30/31).
        
        // Let's assume the user wants Day 1 vs Day 1, Day 2 vs Day 2.
        // I will generate data for each day of the month.
        
        $daysInMonth = $date->daysInMonth;
        for ($day = 1; $day <= $daysInMonth; $day++) {
             // Just creating some random number of entries per day
             $count = rand(5, 20); 
             $timestamp = $date->copy()->setDay($day)->setHour(rand(8, 18));
             $this->createData($userId, $timestamp, $count);
        }
    }
}
