<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BibleBook;

class BibleBookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['name' => 'Genesis', 'testament' => 'Old', 'book_order' => 1],
            ['name' => 'Exodus', 'testament' => 'Old', 'book_order' => 2],
            ['name' => 'Leviticus', 'testament' => 'Old', 'book_order' => 3],
            ['name' => 'Numbers', 'testament' => 'Old', 'book_order' => 4],
            ['name' => 'Deuteronomy', 'testament' => 'Old', 'book_order' => 5],
            ['name' => 'Joshua', 'testament' => 'Old', 'book_order' => 6],
            ['name' => 'Judges', 'testament' => 'Old', 'book_order' => 7],
            ['name' => 'Ruth', 'testament' => 'Old', 'book_order' => 8],
            ['name' => '1 Samuel', 'testament' => 'Old', 'book_order' => 9],
            ['name' => '2 Samuel', 'testament' => 'Old', 'book_order' => 10],
            ['name' => '1 Kings', 'testament' => 'Old', 'book_order' => 11],
            ['name' => '2 Kings', 'testament' => 'Old', 'book_order' => 12],
            ['name' => '1 Chronicles', 'testament' => 'Old', 'book_order' => 13],
            ['name' => '2 Chronicles', 'testament' => 'Old', 'book_order' => 14],
            ['name' => 'Ezra', 'testament' => 'Old', 'book_order' => 15],
            ['name' => 'Nehemiah', 'testament' => 'Old', 'book_order' => 16],
            ['name' => 'Esther', 'testament' => 'Old', 'book_order' => 17],
            ['name' => 'Job', 'testament' => 'Old', 'book_order' => 18],
            ['name' => 'Psalms', 'testament' => 'Old', 'book_order' => 19],
            ['name' => 'Proverbs', 'testament' => 'Old', 'book_order' => 20],
            ['name' => 'Ecclesiastes', 'testament' => 'Old', 'book_order' => 21],
            ['name' => 'Song of Solomon', 'testament' => 'Old', 'book_order' => 22],
            ['name' => 'Isaiah', 'testament' => 'Old', 'book_order' => 23],
            ['name' => 'Jeremiah', 'testament' => 'Old', 'book_order' => 24],
            ['name' => 'Lamentations', 'testament' => 'Old', 'book_order' => 25],
            ['name' => 'Ezekiel', 'testament' => 'Old', 'book_order' => 26],
            ['name' => 'Daniel', 'testament' => 'Old', 'book_order' => 27],
            ['name' => 'Hosea', 'testament' => 'Old', 'book_order' => 28],
            ['name' => 'Joel', 'testament' => 'Old', 'book_order' => 29],
            ['name' => 'Amos', 'testament' => 'Old', 'book_order' => 30],
            ['name' => 'Obadiah', 'testament' => 'Old', 'book_order' => 31],
            ['name' => 'Jonah', 'testament' => 'Old', 'book_order' => 32],
            ['name' => 'Micah', 'testament' => 'Old', 'book_order' => 33],
            ['name' => 'Nahum', 'testament' => 'Old', 'book_order' => 34],
            ['name' => 'Habakkuk', 'testament' => 'Old', 'book_order' => 35],
            ['name' => 'Zephaniah', 'testament' => 'Old', 'book_order' => 36],
            ['name' => 'Haggai', 'testament' => 'Old', 'book_order' => 37],
            ['name' => 'Zechariah', 'testament' => 'Old', 'book_order' => 38],
            ['name' => 'Malachi', 'testament' => 'Old', 'book_order' => 39],
            ['name' => 'Matthew', 'testament' => 'New', 'book_order' => 40],
            ['name' => 'Mark', 'testament' => 'New', 'book_order' => 41],
            ['name' => 'Luke', 'testament' => 'New', 'book_order' => 42],
            ['name' => 'John', 'testament' => 'New', 'book_order' => 43],
            ['name' => 'Acts', 'testament' => 'New', 'book_order' => 44],
            ['name' => 'Romans', 'testament' => 'New', 'book_order' => 45],
            ['name' => '1 Corinthians', 'testament' => 'New', 'book_order' => 46],
            ['name' => '2 Corinthians', 'testament' => 'New', 'book_order' => 47],
            ['name' => 'Galatians', 'testament' => 'New', 'book_order' => 48],
            ['name' => 'Ephesians', 'testament' => 'New', 'book_order' => 49],
            ['name' => 'Philippians', 'testament' => 'New', 'book_order' => 50],
            ['name' => 'Colossians', 'testament' => 'New', 'book_order' => 51],
            ['name' => '1 Thessalonians', 'testament' => 'New', 'book_order' => 52],
            ['name' => '2 Thessalonians', 'testament' => 'New', 'book_order' => 53],
            ['name' => '1 Timothy', 'testament' => 'New', 'book_order' => 54],
            ['name' => '2 Timothy', 'testament' => 'New', 'book_order' => 55],
            ['name' => 'Titus', 'testament' => 'New', 'book_order' => 56],
            ['name' => 'Philemon', 'testament' => 'New', 'book_order' => 57],
            ['name' => 'Hebrews', 'testament' => 'New', 'book_order' => 58],
            ['name' => 'James', 'testament' => 'New', 'book_order' => 59],
            ['name' => '1 Peter', 'testament' => 'New', 'book_order' => 60],
            ['name' => '2 Peter', 'testament' => 'New', 'book_order' => 61],
            ['name' => '1 John', 'testament' => 'New', 'book_order' => 62],
            ['name' => '2 John', 'testament' => 'New', 'book_order' => 63],
            ['name' => '3 John', 'testament' => 'New', 'book_order' => 64],
            ['name' => 'Jude', 'testament' => 'New', 'book_order' => 65],
            ['name' => 'Revelation', 'testament' => 'New', 'book_order' => 66],
        ];

        foreach ($books as $book) {
            BibleBook::create($book);
        }
    }
}