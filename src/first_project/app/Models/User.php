<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'theme_id',
        'avatar',
        'preferences',
        'permissions',
        'verification_code',
    ];

    public function reservation(){
        return $this->hasOne(Produit::class,'user_id');
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    public function playlists()
    {
        return $this->hasMany(Playlist::class);
    }

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }

    public function streamings()
    {
        return $this->hasMany(Streaming::class);
    }

    public function followedArtists()
    {
        return $this->belongsToMany(Artist::class);
    }

    public function likedPlaylists()
    {
        return $this->belongsToMany(Playlist::class, 'playlist_user_like')->withTimestamps();
    }

    public function likedTracks()
    {
        return $this->belongsToMany(Track::class, 'track_user_like')->withTimestamps();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'         => 'hashed',
        'preferences'      => 'array',
        'permissions'      => 'array',
    ];

    public function hasPermission($permission)
    {
        if ($this->role === 'admin') {
            return true;
        }

        if ($this->role === 'moderator' && is_array($this->permissions)) {
            // Si on demande la lecture, et que l'utilisateur a le droit d'update ou delete, on l'accorde
            if (str_ends_with($permission, ':read')) {
                $resource = explode(':', $permission)[0];
                if (in_array($resource . ':create', $this->permissions) || in_array($resource . ':update', $this->permissions) || in_array($resource . ':delete', $this->permissions)) {
                    return true;
                }
            }
            
            return in_array($permission, $this->permissions);
        }

        return false;
    }
}
