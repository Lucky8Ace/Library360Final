<?php


namespace App\Models;

use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;



class BookLiv extends Authenticatable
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
}
