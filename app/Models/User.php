<?php

namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'patron_id',
        'firstname',
        'surname',
        'email',
        'phone',
        'category',
        'year_level',
        'course',
        'notes',
        'password',
        'name',
        'profile_picture',   // ← ADD THIS
    ];


        protected $hidden = [
        'password',
        'remember_token',
    ];



    public function getRouteKeyName()
{
    return 'patron_id'; // This tells Laravel to use patron_id for route binding
}






}



