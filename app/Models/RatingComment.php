<?php


namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;
use Carbon\Carbon;

class RatingComment extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'rating_comments';

    protected $fillable = [
        'patron_id',
        'name',
        'book_title',
        'rating',
        'comment',
        'date',
        'created_at',
        'updated_at',
    ];

    protected $dates = [
        'date', 'created_at', 'updated_at'
    ];
}
