<?php

namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BookHighModels extends Authenticatable
{
    protected $connection = 'mongodb'; // MongoDB connection
    protected $collection = 'bookLiv';   // MongoDB collection name

     protected $fillable = [
        'cover_image', // This will store the URL (uploaded or external)
        'title',
        'author',
        'year',
        'language',
        'genre',
        'description',
        'availability',
        'format',
        'copies'
    ];

    protected $casts = [
        'year' => 'integer',
        'copies' => 'integer',
    ];


    public function getImageUrlAttribute()
    {
        if ($this->cover_image) {
            if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
                return $this->cover_image;
            }

            if (Storage::disk('public')->exists($this->cover_image)) {
                return Storage::disk('public')->url($this->cover_image);
            }
        }

        return 'https://via.placeholder.com/300x400/cccccc/666666?text=No+Cover';
    }

    public function getAvailableAttribute()
    {
        return $this->availability === 'available' || $this->availability === 'Available';
    }
}
