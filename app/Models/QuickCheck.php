<?php

namespace App\Models;
namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;


class QuickCheck extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'circulation_models';
    protected $primaryKey = '_id';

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
        'fine_currency'
    ];

    protected $casts = [
        'loan_date' => 'datetime',
        'due_date' => 'datetime',
        'return_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
