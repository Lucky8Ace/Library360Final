<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class uiTEST extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status', 'created_at', 'updated_at',
    ];

    protected $dates = ['created_at', 'updated_at'];

    protected $primaryKey = '_id'; // MongoDB ObjectId
    public $incrementing = false;   // Mongo _id is not auto-increment
}
