<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use MongoDB\Laravel\Eloquent\DocumentModel;

/**
 * Auth User backed by MongoDB.
 * 
 * Auth User already implements the necessary traits for authentication, but we need to extend it for MongoDB.
 * We use the DocumentModel trait from the MongoDB Laravel package to enable MongoDB support.
 * 
 * Authenticable: Laravel's base class for user authentication.
 * DocumentModel: Trait from the MongoDB Laravel package that provides MongoDB-specific functionality for BSON types, hybrid relationships, and MongoDB features.
 */

class User extends Authenticatable
{
    //DocumentModel: imports MongoDB-specific functionality for Eloquent models.
    use DocumentModel;

    protected $connection = 'mongodb'; // This tells Eloquent to use the MongoDB connection.
    protected $guarded = [];// Allow mass assignment. Simplifies inheritance but child models can override.
    protected $hidden = ['password', 'remember_token'];
    /**
     * Defines which attributes should be hidden when the model is serialized to array or JSON.
     * This is important for security, to avoid exposing sensitive information in API responses.
     */

    /**
     * Basic fields per specification.
     * 
     * Ensures that when you interact with 'active' and 'banned', they are treated as PHP booleans.
     * e.g. if MongoDB stores them as integers (0/1) or (true/false), Eloquent will normalize them to true/false automatically.
     */
    protected $casts = [
        'active' => 'boolean',
        'banned' => 'boolean',
    ];
    
}
