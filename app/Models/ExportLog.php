<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class ExportLog extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'export_logs';

    protected $fillable = [
        'collection',
        'user',
        'ip',
        'exported_at'
    ];
}
