<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'artist_id',
        'titre',
        'annee',
        'pochette',
        'genre',
        'status',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function tracks()
    {
        return $this->hasMany(Track::class);
    }

    public function getPochetteAttribute($value): ?string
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

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
