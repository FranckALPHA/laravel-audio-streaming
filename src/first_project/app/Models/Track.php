<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Track extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'titre',
        'duree',
        'genre',
        'url_fichier',
        'nb_ecoutes',
        'date_publication',
        'status',
    ];

    protected $casts = [
        'date_publication' => 'date',
    ];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function playlists()
    {
        return $this->belongsToMany(Playlist::class);
    }

    public function streamings()
    {
        return $this->hasMany(Streaming::class);
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'track_user_like')->withTimestamps();
    }

    public function getUrlFichierAttribute($value): ?string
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

    public function getPlayableUrlAttribute(): string
    {
        if ($this->url_fichier) {
            return $this->url_fichier;
        }

        $fallbacks = [
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
        ];

        return $fallbacks[$this->id % count($fallbacks)];
    }

    public function getMediaTypeAttribute(): string
    {
        $url = (string) ($this->url_fichier ?? '');
        if ($url === '') {
            return 'audio';
        }

        $path = parse_url($url, PHP_URL_PATH) ?: $url;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $videoExtensions = ['mp4', 'webm', 'ogv', 'm3u8', 'mov', 'mkv'];

        return in_array($ext, $videoExtensions, true) ? 'video' : 'audio';
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
