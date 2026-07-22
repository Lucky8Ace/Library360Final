<?php

namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;



class SearchRes extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'book_livs'; // ✅ fix this

    protected $fillable = [
        'title',
        'author',
        'year',
        'language',
        'genre',
        'description',
        'availability',
        'format',
        'copies',
        'cover_image',
        'location',
        'publisher',
        'callnumber',
        'series',
        'isbn'
    ];

    protected $casts = [
        'year' => 'integer',
        'copies' => 'integer',
    ];

    public function getAvailableAttribute()
    {
        return $this->availability === 'available';
    }

    public function getDecadeAttribute()
    {
        if (!$this->year) return 'unknown';
        $decade = floor($this->year / 10) * 10;
        return $decade . 's';
    }

    public function getCoverAttribute()
    {
        return $this->cover_image;
    }
}

