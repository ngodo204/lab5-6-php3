<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'poster',
        'intro',
        'release_date',
        'genre_id',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];
    

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    // Accessor để hiển thị đường dẫn đầy đủ poster
    public function getPosterUrlAttribute()
    {
        if ($this->poster) {
            return Storage::url($this->poster);
        }
        return null;
    }
}
