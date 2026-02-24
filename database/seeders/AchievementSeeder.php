<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            // First Entry
            ['title' => 'First Progress Entry', 'description' => 'You logged your first progress entry!'],
            ['title' => 'Strong Start', 'description' => 'You created your fitness profile and started your journey!'],

            // Tracking Consistency
            ['title' => 'Tracked 10 times in a row', 'description' => 'You have tracked your progress 10 times in a row!'],
            ['title' => 'Progress Enthusiast', 'description' => 'You logged 20 progress entries — keep it up!'],
            ['title' => 'Consistency Champion', 'description' => 'You tracked your progress for 30 days in a row!'],

            // Weight Loss
            ['title' => 'Lost 2kg (from start)', 'description' => 'Congratulations on losing 2 kilograms!'],
            ['title' => 'Lost 5kg', 'description' => 'Congratulations on losing 5 kilograms!'],
            ['title' => 'Lost 10kg (from start)', 'description' => 'Congratulations on losing 10 kilograms!'],
            ['title' => 'Lost 15kg (from start)', 'description' => 'Congratulations on losing 15 kilograms!'],
            ['title' => 'Lost 2kg (since last entry)', 'description' => 'Great job losing 2kg since your last check-in!'],
            ['title' => 'Lost 5kg (since last entry)', 'description' => 'Amazing! You lost 5kg since your last entry!'],

            // Weight Gain
            ['title' => 'Gained 2kg (from start)', 'description' => 'Congratulations on gaining 2 kilograms!'],
            ['title' => 'Gained 5kg', 'description' => 'Congratulations on gaining 5 kilograms!'],
            ['title' => 'Gained 10kg (from start)', 'description' => 'Congratulations on gaining 10 kilograms!'],
            ['title' => 'Gained 2kg (since last entry)', 'description' => 'Great job gaining 2kg since your last check-in!'],
            ['title' => 'Gained 5kg (since last entry)', 'description' => 'Amazing! You gained 5kg since your last entry!'],

            // BMI Achievements
            ['title' => 'BMI improved by 1 point', 'description' => 'Your BMI improved by 1 point!'],
            ['title' => 'BMI improved by 2 points', 'description' => 'Your BMI improved by 2 points!'],
            ['title' => 'BMI improved by 3 points', 'description' => 'Your BMI improved by 3 points!'],
            ['title' => 'Healthy BMI range achieved', 'description' => 'You reached a healthy BMI range!'],
            ['title' => 'BMI Normalized', 'description' => 'You reached a healthy BMI range (18.5–24.9).'],

            // Time-based
            ['title' => 'Persistence Pays Off', 'description' => 'You logged progress entries for 3 months straight!'],
            ['title' => '6 months of consistency', 'description' => 'You have been consistent for 6 months!'],
            ['title' => 'Year of Progress', 'description' => 'You have been tracking your journey for one year. Incredible dedication!'],

            // Special
            ['title' => 'Comeback', 'description' => 'You returned after more than 30 days and started tracking again.'],
            ['title' => 'Halfway There', 'description' => 'You are halfway to your goal — keep going!'],
            ['title' => 'Goal Achieved', 'description' => 'You reached your fitness goal! Congratulations!'],
            ['title' => 'Weight Maintainer', 'description' => 'You maintained your weight for 2 months — excellent balance!'],
        ];

        foreach ($achievements as $a) {
            Achievement::firstOrCreate(['title' => $a['title']], $a);
        }
    }
}