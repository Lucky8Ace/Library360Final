<?php
namespace App\Models;
use App\Http\Controllers\PatronController;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Jenssegers\Mongodb\Eloquent\Model;


class CirculationModel extends Authenticatable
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
    ];

    protected $dates = [
        'loan_date',
        'due_date',
        'return_date',
    ];

    protected $casts = [
        'fine_amount' => 'float',
        'loan_period_days' => 'integer',
    ];
}
