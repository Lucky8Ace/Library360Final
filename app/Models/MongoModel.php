<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
//The base Eloquent model provided by Laravel for ORM functionality.
use MongoDB\Laravel\Eloquent\DocumentModel; 
//A trait provided by the MongoDB driver for Laravel, which adds MongoDB-specific functionality to Eloquent models (like handling BSON types, ObjectIds, and hybrid relations).
use MongoDB\BSON\ObjectId;

//Base Mongo model helper.


/**
 * All Mongo models extend this.
 * Includes hybrid relationships support, etc.
 * 
 * MongoModel: cannot be initiated directly. Must be extended to specific MongoDB models.
 */

abstract class MongoModel extends Model
{
    //DocumentModel: imports MongoDB-specific functionality for Eloquent models.
    use DocumentModel;

    protected $connection = 'mongodb'; // This tells Eloquent to use the MongoDB connection.
    protected $guarded = []; // Allow mass assignment. Simplifies inheritance but child models can override.
    protected $keyType = 'string'; // Use string for MongoDB ObjectId. Eloquent assumes integer by default.

    /**
     * MongoDB IDs are usually strings(ObjectIds) by default. Ensures Eloquent treats _id correctly.
     * 
     * If you want ObjectIds, cast appropriately. laravel-mongodb package handles this.
     * 
     * protected $casts = ['_id' => \MongoDB\Laravel\Eloquent\Casts\ObjectId::class]; // :contentReference[oaicite:3]{index=3}
     */
}
