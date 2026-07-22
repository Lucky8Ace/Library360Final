<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class MongoLibrary extends Model
{
    protected $collection = 'book_catalogs';
    protected $connection = 'mongodb';

    // Specify the primary key if different
    protected $primaryKey = '_id';

    // Enable if you need timestamps
    public $timestamps = true;

    // Cast the descriptive_fields to array for better handling
    protected $casts = [
        'descriptive_fields' => 'array',
        'holdings' => 'array',
        'fixed_fields' => 'array',
        'access_points' => 'array',
        'notes' => 'array'
    ];
}
