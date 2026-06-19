<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaylistItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'playlist_id',
        'item_type',
        'item_title',
        'item_content',
        'item_reference',
        'item_label',
        'item_source_id',
        'order_position',
    ];

    public function playlist()
    {
        return $this->belongsTo(Playlist::class);
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->item_type) {
            'bible' => 'bi-book-half',
            'hymn'  => 'bi-music-note-beamed',
            'media' => 'bi-images',
            'note'  => 'bi-sticky',
            default => 'bi-file',
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->item_type) {
            'bible' => '#e94560',
            'hymn'  => '#198754',
            'media' => '#0d6efd',
            'note'  => '#fd7e14',
            default => '#888',
        };
    }
}