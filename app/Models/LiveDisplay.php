<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveDisplay extends Model
{
    protected $table = 'live_display';

    protected $fillable = [
        'content_type',
        'content_main',
        'content_reference',
        'content_label',
        'media_background_id',
        'is_live',
        'headline',
        'headline_visible',
        'headline_color',
        'headline_bg',
    ];

    protected $casts = [
        'is_live'          => 'boolean',
        'headline_visible' => 'boolean',
    ];

    public static function current(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'content_type'      => 'blank',
                'content_main'      => null,
                'content_reference' => null,
                'content_label'     => null,
                'is_live'           => true,
                'headline'          => null,
                'headline_visible'  => false,
                'headline_color'    => '#ffffff',
                'headline_bg'       => 'rgba(0,0,0,0.6)',
            ]
        );
    }
}