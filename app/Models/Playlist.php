<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'service_date',
        'created_by',
    ];

    protected $casts = [
        'service_date' => 'date',
    ];

    public function items()
    {
        return $this->hasMany(PlaylistItem::class)->orderBy('order_position');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active'   => 'success',
            'archived' => 'secondary',
            default    => 'warning',
        };
    }
}