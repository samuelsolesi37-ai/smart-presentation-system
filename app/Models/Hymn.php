<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hymn extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'hymn_number',
        'author',
        'category',
        'verse1',
        'verse2',
        'verse3',
        'verse4',
        'verse5',
        'verse6',
        'verse7',
        'verse8',
        'chorus',
        'chorus2',
        'pre_chorus',
        'bridge',
    ];

    public function getSectionsAttribute(): array
    {
        $sections = [];
        if ($this->verse1)     $sections['Verse 1']     = $this->verse1;
        if ($this->chorus)     $sections['Chorus']      = $this->chorus;
        if ($this->verse2)     $sections['Verse 2']     = $this->verse2;
        if ($this->pre_chorus) $sections['Pre-Chorus']  = $this->pre_chorus;
        if ($this->chorus2)    $sections['Chorus 2']    = $this->chorus2;
        if ($this->verse3)     $sections['Verse 3']     = $this->verse3;
        if ($this->verse4)     $sections['Verse 4']     = $this->verse4;
        if ($this->verse5)     $sections['Verse 5']     = $this->verse5;
        if ($this->verse6)     $sections['Verse 6']     = $this->verse6;
        if ($this->verse7)     $sections['Verse 7']     = $this->verse7;
        if ($this->verse8)     $sections['Verse 8']     = $this->verse8;
        if ($this->bridge)     $sections['Bridge']      = $this->bridge;
        return $sections;
    }
}