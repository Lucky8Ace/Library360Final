<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use MongoDB\Client as MongoClient;
use Carbon\Carbon;

class PatronController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patron_id' => 'required|string|unique:users,patron_id',
            'firstname' => 'required|string',
            'surname' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'category' => 'required|string',
            'year_level' => 'required|string',
            'course' => 'required|string',
            'notes' => 'nullable|string',
            'password' => 'required|string|min:8',
        ]);

        // Combine first name + surname into a full name
        $validated['name'] = trim($validated['firstname'] . ' ' . $validated['surname']);
        $validated['password'] = Hash::make($validated['password']);

        $patron = User::create($validated);

        try {
            $client = new MongoClient('mongodb://127.0.0.1:27017');
            $db = $client->selectDatabase('Library360');
            $apiLogs = $db->selectCollection('ApiLogs');

            $apiLogs->insertOne([
                'type' => 'Patron Added',
                'email' => Auth::user()->email ?? 'system', // the account performing the action
                'ip' => request()->ip(),
                'user_agent' => request()->header('User-Agent'),
                'route' => request()->path(),
                'method' => request()->method(),
                'status' => 'success',
                'timestamp' => new \MongoDB\BSON\UTCDateTime()
            ]);
        } catch (\Exception $e) {
            // silently ignore logging failure
        }

        return response()->json([
            'success' => true,
            'message' => 'Patron added successfully!',
            'data' => $patron
        ]);
    }


public function update(Request $request, $id)
{
    try {
        $patron = User::where('patron_id', $id)->firstOrFail();

        // Get all input data (works for both FormData and JSON)
        $data = $request->all();

        $validator = Validator::make($data, [
            'patron_id' => 'required|string|unique:users,patron_id,' . $patron->patron_id . ',patron_id',
            'firstname' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $patron->patron_id . ',patron_id',
            'phone' => 'nullable|string',
            'category' => 'required|string',
            'year_level' => 'required|string',
            'course' => 'required|string',
            'notes' => 'nullable|string',
            'password' => 'nullable|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $client = new MongoClient('mongodb://127.0.0.1:27017');
            $db = $client->selectDatabase('Library360');
            $apiLogs = $db->selectCollection('ApiLogs');

            $apiLogs->insertOne([
                'type' => 'Patron Updated',
                'email' => Auth::user()->email ?? 'system',
                'ip' => request()->ip(),
                'user_agent' => request()->header('User-Agent'),
                'route' => request()->path(),
                'method' => request()->method(),
                'status' => 'success',
                'timestamp' => new \MongoDB\BSON\UTCDateTime()
            ]);
        } catch (\Exception $e) {
            // fail silently
        }

        // Update full name
        $patron->name = trim($data['firstname'] . ' ' . $data['surname']);

        // Update basic fields
        $patron->firstname = $data['firstname'];
        $patron->surname = $data['surname'];
        $patron->email = $data['email'];
        $patron->phone = $data['phone'] ?? null;
        $patron->category = $data['category'];
        $patron->year_level = $data['year_level'];
        $patron->course = $data['course'];
        $patron->notes = $data['notes'] ?? null;
        $patron->patron_id = $data['patron_id'];

        // ✅ Handle password change if provided (no current_password check)
        if (!empty($data['password'])) {
            $patron->password = Hash::make($data['password']);
        }

        $patron->save();

        return response()->json([
            'success' => true,
            'message' => 'Patron updated successfully!',
            'data' => $patron
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Patron not found'
        ], 404);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating patron: ' . $e->getMessage()
        ], 500);
    }
}

public function destroy(Request $request, $patronId)
{
    try {
        // Connect to MongoDB
        $client = new \MongoDB\Client(env('MONGO_DSN', 'mongodb://127.0.0.1:27017'));
        $db = $client->selectDatabase('Library360');
        $usersCollection = $db->selectCollection('users');

        // Find the user by patron_id or MongoDB ID
        $dbId = $request->input('db_id'); // optional MongoDB _id
        $filter = $dbId
            ? ['_id' => new \MongoDB\BSON\ObjectId($dbId)]
            : ['patron_id' => $patronId];

        $result = $usersCollection->deleteOne($filter);

        if ($result->getDeletedCount() > 0) {
            // Log successful deletion
            try {
                $apiLogs = $db->selectCollection('ApiLogs');
                $apiLogs->insertOne([
                    'type' => 'Patron Deleted',
                    'patron_id' => $patronId,
                    'email' => Auth::user()->email ?? 'system',
                    'ip' => $request->ip(),
                    'user_agent' => $request->header('User-Agent'),
                    'route' => $request->path(),
                    'method' => $request->method(),
                    'status' => 'success',
                    'timestamp' => new \MongoDB\BSON\UTCDateTime()
                ]);
            } catch (\Exception $e) {
                // fail silently
            }

            return response()->json([
                'success' => true,
                'message' => 'Patron deleted successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Patron not found or already deleted.'
            ], 404);
        }

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error deleting patron: ' . $e->getMessage()
        ], 500);
    }
}


//login





}
