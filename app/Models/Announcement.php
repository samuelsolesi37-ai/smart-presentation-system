<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'text_size',
        'bg_color',
        'text_color',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFontSizeAttribute(): string
    {
        return match($this->text_size) {
            'small'  => '2vw',
            'large'  => '5vw',
            'xlarge' => '7vw',
            default  => '3.5vw',
        };
    }
}