<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $books = [
            [
                'isbncode' => '9784101010014',
                'title' => '吾輩は猫である',
                'author' => '夏目漱石',
                'publicationdate' => '1905-01-01',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=1',
                'genres' => ['小説'],
            ],
            [
                'isbncode' => '9784422100524',
                'title' => '人を動かす',
                'author' => 'D・カーネギー',
                'publicationdate' => '1936-10-01',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=2',
                'genres' => ['ビジネス', '自己啓発'],
            ],
            [
                'isbncode' => '9784873115658',
                'title' => 'リーダブルコード',
                'author' => 'Dustin Boswell',
                'publicationdate' => '2012-06-23',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=3',
                'genres' => ['技術書'],
            ],
            [
                'isbncode' => '9784863940246',
                'title' => '7つの習慣',
                'author' => 'スティーブン・R・コヴィー',
                'publicationdate' => '2013-08-30',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=4',
                'genres' => ['ビジネス', '自己啓発'],
            ],
            [
                'isbncode' => '9784101010021',
                'title' => '坊っちゃん',
                'author' => '夏目漱石',
                'publicationdate' => '1906-04-01',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=5',
                'genres' => ['小説'],
            ],
            [
                'isbncode' => '9784309226712',
                'title' => 'サピエンス全史',
                'author' => 'ユヴァル・ノア・ハラリ',
                'publicationdate' => '2016-09-08',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=6',
                'genres' => ['歴史', '科学'],
            ],
            [
                'isbncode' => '9784048930598',
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publicationdate' => '2017-12-18',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=7',
                'genres' => ['技術書'],
            ],
            [
                'isbncode' => '9784478025819',
                'title' => '嫌われる勇気',
                'author' => '岸見一郎・古賀史健',
                'publicationdate' => '2013-12-13',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=8',
                'genres' => ['自己啓発'],
            ],
            [
                'isbncode' => '9784163902302',
                'title' => '火花',
                'author' => '又吉直樹',
                'publicationdate' => '2015-03-11',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=9',
                'genres' => ['小説'],
            ],
            [
                'isbncode' => '9784822289607',
                'title' => 'FACTFULNESS',
                'author' => 'ハンス・ロスリング',
                'publicationdate' => '2019-01-11',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=10',
                'genres' => ['ビジネス', '科学'],
            ],
            [
                'isbncode' => '9784822251468',
                'title' => 'コンテナ物語',
                'author' => 'マルク・レビンソン',
                'publicationdate' => '2007-01-18',
                'description' => '説明文',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=11',
                'genres' => ['ビジネス', '歴史'],
            ],
        ];
        foreach ($books as $bookData) {
            $genreNames = $bookData['genres'];
            unset($bookData['genres']);
            $book = Book::firstOrCreate(
                ['isbncode' => $bookData['isbncode']],
                array_merge($bookData, [
                    'user_id' => $user->id,
                ])
            );
            $genreIds = Genre::whereIn('name', $genreNames)
                ->pluck('id');
            $book->genres()->sync($genreIds);
        }
    }
}
