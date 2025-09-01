<?php

namespace App\Models;

/**
 * Core collections (Model: Book & BookCopy)
 * 
 * Books (MARC fields + image + color tags + per copy has its own accession number)
 * BookCopies each with accession number + status.
 * Loans (borrow/return tracking, due dates, fines)
 * Reservations (hold requests)
 * Feedback (ratings, reviews)
 * Notifications
 * Attendance (RFID scans)
 * Schedules (class schedules for BED for teacher notifications)
 * PrecomputedMetrics (for dashboards)
 * 
 */


/**
 * Book extends MongoModel so it automaticcally:
 * - uses MongoDB connection.
 * - supports hybrid relations (DocumentModel trait).
 * - treats _id as string by default.
 * - has all attribute mass assignment enabled.
 */
class Book extends MongoModel
{
    protected $collection = 'books'; 
    //'books': MongoDB collection name. Eloquent would assume 'books' anyway. But this makes it explicit.

    protected $cast = [
        'tags' => 'array', //always returned as array.
        'marc' => 'array', //stored as JSON, but cast to an array for easy access.
    ];

    /**
     * e.g. department = 'BED' | 'HED',
     *      images can be URLs or GridFS references.
     * 
     * In SQL-backed Eloquent models, Laravel figures out the columns from the database table.
     * Since MongoDB's schema is flexible, you can just add any attributes you want to the model.
     * 'department' & 'image' does not need to be in the code, this are just examples of dynamic attributes stored in the MongoDB collection.
     * 
     */

    public function copies()
    {
        return $this->hasMany(BookCopy::class, 'book_id', '_id');
        /**
         * a 'Book' can have many 'BookCopies'.
         * BookCopy: book_id TO Book: _id
         */
    }

    public function averageRating()
    {
        return $this->hasMany(Feedback::class, 'book_id', '_id')->avg('rating');
        /**
         * fetches all 'Feedback' related to 'Book'.
         * runs an aggregate query to compute the average 'rating'.
         * useful for quick access, but the runs the DB query when called.
         */
    }
    
}
