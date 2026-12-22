<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
    [
        'user_id' => 1,
        'book_id' => 1,
        'rating' => 5,
        'comment' => '面白い',
    ],
    [
        'user_id' => 1,
        'book_id' => 2,
        'rating' => 4,
        'comment' => '興味深い',
    ],
    [
        'user_id' => 1,
        'book_id' => 4,
        'rating' => 5,
        'comment' => '面白い',
    ],
    [
        'user_id' => 1,
        'book_id' => 5,
        'rating' => 3,
        'comment' => '難しい',
    ],
    [
        'user_id' => 1,
        'book_id' => 8,
        'rating' => 4,
        'comment' => '面白い',
    ],
    [
        'user_id' => 1,
        'book_id' => 11,
        'rating' => 3,
        'comment' => '難しい',
    ],
    [
        'user_id' => 2,
        'book_id' => 1,
        'rating' => 4,
        'comment' => '面白い',
    ],
    [
        'user_id' => 2,
        'book_id' => 3,
        'rating' => 4,
        'comment' => '興味深い',
    ],
    [
        'user_id' => 2,
        'book_id' => 7,
        'rating' => 4,
        'comment' => '面白い',
    ],
    [
        'user_id' => 2,
        'book_id' => 8,
        'rating' => 4,
        'comment' => 'おもしろい',
    ],
    [
        'user_id' => 2,
        'book_id' => 9,
        'rating' => 4,
        'comment' => '面白かった',
    ],
    [
        'user_id' => 2,
        'book_id' => 11,
        'rating' => 5,
        'comment' => 'お気に入り',
    ],
    [
        'user_id' => 3,
        'book_id' => 1,
        'rating' => 5,
        'comment' => 'おすすめです',
    ],
    [
        'user_id' => 3,
        'book_id' => 5,
        'rating' => 5,
        'comment' => '面白いです',
    ],
    [
        'user_id' => 3,
        'book_id' => 6,
        'rating' => 4,
        'comment' => '興味深いです',
    ],
    [
        'user_id' => 3,
        'book_id' => 7,
        'rating' => 4,
        'comment' => '面白かったです',
    ],
    [
        'user_id' => 3,
        'book_id' => 10,
        'rating' => 5,
        'comment' => '面白かった',
    ],
    [
        'user_id' => 3,
        'book_id' => 11,
        'rating' => 4,
        'comment' => 'おすすめです',
    ],
    [
        'user_id' => 4,
        'book_id' => 2,
        'rating' => 4,
        'comment' => 'おもしろい',
    ],
    [
        'user_id' => 4,
        'book_id' => 3,
        'rating' => 5,
        'comment' => 'お気に入り',
    ],
    [
        'user_id' => 4,
        'book_id' => 6,
        'rating' => 5,
        'comment' => '興味深い',
    ],
    [
        'user_id' => 4,
        'book_id' => 8,
        'rating' => 4,
        'comment' => '興味深い',
    ],
    [
        'user_id' => 4,
        'book_id' => 9,
        'rating' => 5,
        'comment' => '面白いです',
    ],
    [
        'user_id' => 4,
        'book_id' => 10,
        'rating' => 3,
        'comment' => '難しい',
    ],
    [
        'user_id' => 5,
        'book_id' => 1,
        'rating' => 3,
        'comment' => '難しい',
    ],
    [
        'user_id' => 5,
        'book_id' => 4,
        'rating' => 4,
        'comment' => '面白い',
    ],
    [
        'user_id' => 5,
        'book_id' => 5,
        'rating' => 5,
        'comment' => 'おすすめです',
    ],
    [
        'user_id' => 5,
        'book_id' => 7,
        'rating' => 4,
        'comment' => '面白い',
    ],
    [
        'user_id' => 5,
        'book_id' => 8,
        'rating' => 5,
        'comment' => 'おもしろい',
    ],
    [
        'user_id' => 5,
        'book_id' => 9,
        'rating' => 4,
        'comment' => 'おすすめ',
    ],
    [
        'user_id' => 5,
        'book_id' => 10,
        'rating' => 3,
        'comment' => '難しい',
    ],
    [
        'user_id' => 5,
        'book_id' => 11,
        'rating' => 4,
        'comment' => '面白い',
    ],
];

foreach ($reviews as $review) {
    Review::create($review);
}
    }
}
