<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ReservationModel extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $connection = 'mongodb';
    protected $collection = 'circulation';

    protected $fillable = [
        'patron_id',
        'item_barcode',
        'title',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'loan_period_days',
        'fine_amount',
        'fine_currency',
        'reservation_date',
        'claim_by_date'
    ];

    protected $dates = [
        'loan_date',
        'due_date',
        'return_date',
        'reservation_date',
        'claim_by_date'
    ];

    protected $casts = [
        'fine_amount' => 'float',
        'loan_period_days' => 'integer',
    ];
}
