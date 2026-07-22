<?php

namespace App\Http\Controllers\L360;

use App\Http\Controllers\Controller;
use App\Models\ExportLog;
use MongoDB\Client as Mongo;
use Illuminate\Support\Facades\Auth;

class ExportTrackerController extends Controller
{
    public function exportCollection($collectionName)
    {
        // connect to mongo
        $mongo = new Mongo(env('MONGO_DSN', 'mongodb://localhost:27017'));
        $db = $mongo->selectDatabase('Library360');

        // get documents
        $data = $db->selectCollection($collectionName)->find()->toArray();

        // log the export
        ExportLog::create([
            'collection' => $collectionName,
            'user' => Auth::user()->email ?? 'guest',
            'ip' => request()->ip(),
            'exported_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'collection' => $collectionName,
            'count' => count($data),
            'data' => $data
        ]);
    }

    public function getExportLogs()
    {
        return ExportLog::orderBy('exported_at', 'desc')->get();
    }
}
