<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'config',
        'styles',
    ];

    protected $casts = [
        'config' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
