<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;

class ReviewLikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = Review::all();
        foreach ($reviews as $review) {
            $users = User::where('id', '!=', $review->user_id)->get();
            $count = rand(0, 3);
            if ($count > 0) {
                $likedUsers = $users->random($count);
                $review->likedByUsers()->syncWithoutDetaching($likedUsers->pluck('id'));
            }
        }
    }
}
