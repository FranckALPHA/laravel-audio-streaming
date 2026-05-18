<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Streaming extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'track_id',
        'session_id',
        'qualite',
        'mode_lecture',
        'en_cache',
        'started_at',
    ];

    protected $casts = [
        'en_cache' => 'boolean',
        'started_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function track()
    {
        return $this->belongsTo(Track::class);
    }
}
