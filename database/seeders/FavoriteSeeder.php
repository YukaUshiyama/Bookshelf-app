<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        foreach ($users as $user) {
            $bookIds = $user->reviews()->pluck('book_id');
            $count = rand(3, 5);
            $favoriteBookIds = $bookIds->random($count);
            $user->favoriteBooks()->syncWithoutDetaching($favoriteBookIds);
        }
    }
}