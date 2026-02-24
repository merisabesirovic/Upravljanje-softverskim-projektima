<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgressEntry;
use App\Models\FitnessProfile;
use App\Models\Achievement;
use Carbon\Carbon;

class ProgressController extends Controller
{
    public function store(Request $request)
    {
        $profile = FitnessProfile::where('user_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'weight' => 'required|numeric',
        ]);

        $bmi = $validated['weight'] / pow($profile->height / 100, 2);

        $entry = ProgressEntry::create([
            'fitness_profile_id' => $profile->id,
            'weight' => $validated['weight'],
            'bmi' => $bmi,
            'logged_at' => now(),
        ]);

        $this->checkAchievements($profile);

        return back()->with('success', 'Unet novi napredak!');
    }

    private function checkAchievements($profile)
    {
        $user = $profile->user;
        $entries = $profile->progressEntries()->orderBy('logged_at')->get();

        if ($entries->isEmpty()) return;

        $startWeight = $entries->first()->weight;
        $latestWeight = $entries->last()->weight;
        $entryCount = $entries->count();

        // For first entry only
        if ($entryCount === 1) {
            $this->award($user, 'First Progress Entry');
            $this->award($user, 'Strong Start');
            return;
        }

        $previousWeight = $entries[$entryCount - 2]->weight;
        $bmiStart = $entries->first()->bmi;
        $bmiLatest = $entries->last()->bmi;

        // Calculate current differences
        $currentWeightLost = $startWeight - $latestWeight;
        $currentWeightGained = $latestWeight - $startWeight;
        $currentRecentLost = $previousWeight - $latestWeight;
        $currentRecentGained = $latestWeight - $previousWeight;
        $bmiChange = $bmiLatest - $bmiStart;

        // Calculate previous differences (for threshold checking)
        $previousWeightLost = $entryCount >= 2 ? $startWeight - $previousWeight : 0;
        $previousWeightGained = $entryCount >= 2 ? $previousWeight - $startWeight : 0;
        
        // For recent achievements, we need to go back one more entry
        $previousRecentLost = 0;
        $previousRecentGained = 0;
        if ($entryCount >= 3) {
            $twoEntriesAgoWeight = $entries[$entryCount - 3]->weight;
            $previousRecentLost = $twoEntriesAgoWeight - $previousWeight;
            $previousRecentGained = $previousWeight - $twoEntriesAgoWeight;
        }

        // 1. Tracking consistency achievements
        if ($entryCount >= 10) $this->award($user, 'Tracked 10 times in a row');
        if ($entryCount >= 20) $this->award($user, 'Progress Enthusiast');
        
        // Check consecutive days
        if ($this->has30ConsecutiveDays($entries)) {
            $this->award($user, 'Consistency Champion');
        }

        // 2. Weight loss achievements - THRESHOLD CROSSING APPROACH
        if ($profile->goal === 'lose') {
            // Long-term weight loss - award only when crossing thresholds
            if ($currentWeightLost >= 2 && $previousWeightLost < 2) {
                $this->award($user, 'Lost 2kg (from start)');
            }
            if ($currentWeightLost >= 5 && $previousWeightLost < 5) {
                $this->award($user, 'Lost 5kg');
            }
            if ($currentWeightLost >= 10 && $previousWeightLost < 10) {
                $this->award($user, 'Lost 10kg (from start)');
            }
            if ($currentWeightLost >= 15 && $previousWeightLost < 15) {
                $this->award($user, 'Lost 15kg (from start)');
            }

            // Recent weight loss - award only when crossing thresholds
            if ($currentRecentLost >= 2 && $previousRecentLost < 2) {
                $this->award($user, 'Lost 2kg (since last entry)');
            }
            if ($currentRecentLost >= 5 && $previousRecentLost < 5) {
                $this->award($user, 'Lost 5kg (since last entry)');
            }
        }

        // 3. Weight gain achievements - THRESHOLD CROSSING APPROACH
        if ($profile->goal === 'gain') {
            // Long-term weight gain - award only when crossing thresholds
            if ($currentWeightGained >= 2 && $previousWeightGained < 2) {
                $this->award($user, 'Gained 2kg (from start)');
            }
            if ($currentWeightGained >= 5 && $previousWeightGained < 5) {
                $this->award($user, 'Gained 5kg');
            }
            if ($currentWeightGained >= 10 && $previousWeightGained < 10) {
                $this->award($user, 'Gained 10kg (from start)');
            }

            // Recent weight gain - award only when crossing thresholds
            if ($currentRecentGained >= 2 && $previousRecentGained < 2) {
                $this->award($user, 'Gained 2kg (since last entry)');
            }
            if ($currentRecentGained >= 5 && $previousRecentGained < 5) {
                $this->award($user, 'Gained 5kg (since last entry)');
            }
        }

        // 4. BMI achievements - THRESHOLD CROSSING APPROACH
        $bmiImprovement = abs($bmiChange);
        $previousBmiChange = $entryCount >= 2 ? abs($previousWeight - $bmiStart) : 0;
        
        if ($bmiImprovement >= 1 && $previousBmiChange < 1) {
            $this->award($user, 'BMI improved by 1 point');
        }
        if ($bmiImprovement >= 2 && $previousBmiChange < 2) {
            $this->award($user, 'BMI improved by 2 points');
        }
        if ($bmiImprovement >= 3 && $previousBmiChange < 3) {
            $this->award($user, 'BMI improved by 3 points');
        }

        // Healthy BMI - award only when entering healthy range
        $wasInHealthyRange = $entryCount >= 2 ? 
            ($entries[$entryCount - 2]->bmi >= 18.5 && $entries[$entryCount - 2]->bmi <= 24.9) : 
            false;
        
        if ($bmiLatest >= 18.5 && $bmiLatest <= 24.9 && !$wasInHealthyRange) {
            $this->award($user, 'BMI Normalized');
            $this->award($user, 'Healthy BMI range achieved');
        }

        // 5. Time-based consistency
        $firstEntryDate = Carbon::parse($entries->first()->logged_at);
        $monthsTracking = now()->diffInMonths($firstEntryDate);

        // For time-based, we can check if this is the first time reaching each duration
        $previousMonths = $entryCount >= 2 ? 
            Carbon::parse($entries[$entryCount - 2]->logged_at)->diffInMonths($firstEntryDate) : 
            0;

        if ($monthsTracking >= 3 && $previousMonths < 3) {
            $this->award($user, 'Persistence Pays Off');
        }
        if ($monthsTracking >= 6 && $previousMonths < 6) {
            $this->award($user, '6 months of consistency');
        }
        if ($monthsTracking >= 12 && $previousMonths < 12) {
            $this->award($user, 'Year of Progress');
        }

        // 6. Comeback achievement
        if ($this->isComeback($entries)) {
            $this->award($user, 'Comeback');
        }

        // 7. Goal achievement based on BMI - award only when first reaching goal
        $previousWasGoal = $entryCount >= 2 ? 
            ($entries[$entryCount - 2]->bmi >= 18.5 && $entries[$entryCount - 2]->bmi <= 24.9) : 
            false;
        
        if ($bmiLatest >= 18.5 && $bmiLatest <= 24.9 && !$previousWasGoal) {
            $this->award($user, 'Goal Achieved');
        }

        // 8. Halfway achievement - award when crossing halfway point
        $idealWeight = 21.7 * pow($profile->height / 100, 2);
        $currentProgress = abs($latestWeight - $startWeight);
        $halfwayPoint = abs($idealWeight - $startWeight) / 2;
        $previousProgress = $entryCount >= 2 ? abs($previousWeight - $startWeight) : 0;
        
        if ($currentProgress >= $halfwayPoint && $previousProgress < $halfwayPoint) {
            $this->award($user, 'Halfway There');
        }
    }

    private function has30ConsecutiveDays($entries)
    {
        $consecutive = 0;
        $currentDate = now()->startOfDay();
        
        $recentEntries = $entries->sortByDesc('logged_at')->take(30);
        
        foreach ($recentEntries as $entry) {
            $entryDate = Carbon::parse($entry->logged_at)->startOfDay();
            
            if ($currentDate->equalTo($entryDate)) {
                $consecutive++;
                $currentDate->subDay();
            } else {
                break;
            }
        }
        
        return $consecutive >= 30;
    }

    private function isComeback($entries)
    {
        if ($entries->count() < 2) return false;

        $latestDate = Carbon::parse($entries->last()->logged_at);
        $previousDate = Carbon::parse($entries[$entries->count() - 2]->logged_at);
        
        return $latestDate->diffInDays($previousDate) > 30;
    }

    private function award($user, $title)
    {
        $achievement = Achievement::where('title', $title)->first();
        
        if ($achievement && !$user->achievements->contains($achievement->id)) {
            $user->achievements()->attach($achievement->id);
        }
    }
}