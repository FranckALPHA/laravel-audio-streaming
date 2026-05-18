<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'description',
        'est_publique',
        'date_creation',
        'cover_url',
        'theme_color'
    ];

    protected $casts = [
        'est_publique' => 'boolean',
        'date_creation' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tracks()
    {
        return $this->belongsToMany(Track::class);
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'playlist_user_like')->withTimestamps();
    }

    public function getCoverUrlAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        if (Str::startsWith($value, ['http://', 'https://', 'data:'])) {
            return $value;
        }

        $path = ltrim($value, '/');

        if (is_file(public_path($path))) {
            return asset($path);
        }

        if (is_file(storage_path('app/public/' . $path))) {
            return asset('storage/' . $path);
        }

        return null;
    }
}
