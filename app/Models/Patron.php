<?php

namespace App\Models;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Jenssegers\Mongodb\Eloquent\Model;

class Patron extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'users'; // the collection in Library360 DB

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
        'profile_picture',
        'password'
    ];
}
