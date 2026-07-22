<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class ApiLog extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'apilogs';

    protected $fillable = [
        'type',
        'email',
        'ip',
        'user_agent',
        'route',
        'method',
        'status',
        'timestamp'
    ];
}
