<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BibleBook;
use App\Models\BibleVerse;

class BibleVerseSeeder extends Seeder
{
    protected $bookChapters = [
        'Genesis' => 50, 'Exodus' => 40, 'Leviticus' => 27, 'Numbers' => 36,
        'Deuteronomy' => 34, 'Joshua' => 24, 'Judges' => 21, 'Ruth' => 4,
        '1 Samuel' => 31, '2 Samuel' => 24, '1 Kings' => 22, '2 Kings' => 25,
        '1 Chronicles' => 29, '2 Chronicles' => 36, 'Ezra' => 10, 'Nehemiah' => 13,
        'Esther' => 10, 'Job' => 42, 'Psalms' => 150, 'Proverbs' => 31,
        'Ecclesiastes' => 12, 'Song of Solomon' => 8, 'Isaiah' => 66,
        'Jeremiah' => 52, 'Lamentations' => 5, 'Ezekiel' => 48, 'Daniel' => 12,
        'Hosea' => 14, 'Joel' => 3, 'Amos' => 9, 'Obadiah' => 1, 'Jonah' => 4,
        'Micah' => 7, 'Nahum' => 3, 'Habakkuk' => 3, 'Zephaniah' => 3,
        'Haggai' => 2, 'Zechariah' => 14, 'Malachi' => 4, 'Matthew' => 28,
        'Mark' => 16, 'Luke' => 24, 'John' => 21, 'Acts' => 28, 'Romans' => 16,
        '1 Corinthians' => 16, '2 Corinthians' => 13, 'Galatians' => 6,
        'Ephesians' => 6, 'Philippians' => 4, 'Colossians' => 4,
        '1 Thessalonians' => 5, '2 Thessalonians' => 3, '1 Timothy' => 6,
        '2 Timothy' => 4, 'Titus' => 3, 'Philemon' => 1, 'Hebrews' => 13,
        'James' => 5, '1 Peter' => 5, '2 Peter' => 3, '1 John' => 5,
        '2 John' => 1, '3 John' => 1, 'Jude' => 1, 'Revelation' => 22,
    ];

    public function run(): void
    {
        ini_set('memory_limit', '512M');

        $this->command->info('Clearing existing verses...');
        BibleVerse::query()->delete();

        $bookModels = BibleBook::orderBy('book_order')->get();

        if ($bookModels->count() === 0) {
            $this->command->error('No Bible books found. Please run BibleBookSeeder first.');
            return;
        }

        foreach ($bookModels as $bookModel) {
            $bookName = $bookModel->name;
            $totalChapters = $this->bookChapters[$bookName] ?? null;

            if (!$totalChapters) {
                $this->command->warn("Skipping {$bookName} - chapter count not found");
                continue;
            }

            $this->command->info("Seeding: {$bookName} ({$totalChapters} chapters)");
            $totalVerses = 0;

            for ($chapter = 1; $chapter <= $totalChapters; $chapter++) {
                $encodedBook = urlencode($bookName);
                $url = "https://bible-api.com/{$encodedBook}+{$chapter}?translation=kjv";

                $maxRetries = 3;
                $response = null;

                for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
                    try {
                        $context = stream_context_create([
                            'http' => [
                                'timeout' => 30,
                                'header' => 'User-Agent: Mozilla/5.0'
                            ]
                        ]);
                        $response = file_get_contents($url, false, $context);
                        if ($response) break;
                    } catch (\Exception $e) {
                        if ($attempt === $maxRetries) {
                            $this->command->warn("Failed {$bookName} {$chapter} after {$maxRetries} attempts");
                        }
                        sleep(2);
                    }
                }

                if (!$response) continue;

                $data = json_decode($response, true);

                if (!isset($data['verses']) || empty($data['verses'])) {
                    continue;
                }

                $verses = [];
                foreach ($data['verses'] as $v) {
                    $verses[] = [
                        'bible_book_id' => $bookModel->id,
                        'version'       => 'KJV',
                        'chapter'       => $v['chapter'],
                        'verse'         => $v['verse'],
                        'content'       => trim($v['text']),
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                }

                if (!empty($verses)) {
                    BibleVerse::insert($verses);
                    $totalVerses += count($verses);
                }

                sleep(1);
            }

            $this->command->info("Done: {$bookName} — {$totalVerses} verses");
        }

        $total = BibleVerse::count();
        $this->command->info('');
        $this->command->info("Bible seeding complete! Total verses: {$total}");
    }
}