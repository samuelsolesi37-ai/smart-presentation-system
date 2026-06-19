<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BibleVerse extends Model
{
    use HasFactory;

    protected $fillable = [
        'bible_book_id',
        'version',
        'chapter',
        'verse',
        'content',
    ];

    public function book()
    {
        return $this->belongsTo(BibleBook::class, 'bible_book_id');
    }
}