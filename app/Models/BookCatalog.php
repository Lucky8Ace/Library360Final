<?php
namespace App\Models;

use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;

class BookCatalog extends Authenticatable
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $collection = 'BookCatalog';

    /**
     * All attributes that can be mass-assigned.
     * This ensures every input from your cataloging form is stored properly.
     */
        protected $fillable = [
        'book_id',
        'fixed_fields',
        'descriptive_fields',
        'access_points',
        'notes',
        'holdings',
        'cataloged_by',
        'cataloged_date',
        'cover_image', // Added cover_image field
    ];


}
