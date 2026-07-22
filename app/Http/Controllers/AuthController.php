<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use MongoDB\Client as MongoClient;
use App\Models\User;
use Carbon\Carbon;
use MongoDB\Client as Mongo;
class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('L360.Index.login');
    }

   public function authenticate(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput($request->except('password'));
    }

    $email = $request->email;
    $password = $request->password;
    $ip = $request->ip();
    $userAgent = $request->header('User-Agent');

    try {
        $client = new MongoClient('mongodb://127.0.0.1:27017');
        $db = $client->selectDatabase('Library360');
        $securityLogs = $db->selectCollection('SecurityLogs');
        $apiLogs = $db->selectCollection('ApiLogs');
        $usersCollection = $db->selectCollection('users');
    } catch (\Exception $e) {
        $securityLogs = $apiLogs = $usersCollection = null;
    }

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();

        // Update user status online
        if ($usersCollection) {
            $usersCollection->updateOne(
                ['email' => $email],
                ['$set' => [
                    'status' => 'online',
                    'last_active' => new \MongoDB\BSON\UTCDateTime()
                ]]
            );
        }

        // Insert successful login into ApiLogs
        if ($apiLogs) {
            $apiLogs->insertOne([
                'type' => 'Login authenticate',
                'email' => $email,
                'ip' => $ip,
                'user_agent' => $userAgent,
                'route' => '/login',
                'method' => 'POST',
                'status' => 'success',
                'timestamp' => new \MongoDB\BSON\UTCDateTime()
            ]);
        }

        // Redirect based on user category
        $user = Auth::user();
        if ($user->category === 'super_admin') {
            return redirect()->route('superadmin.dashboard')
                ->with('success', 'Login successful! Welcome to Super Admin Dashboard!');
        }

        if (in_array($user->category, ['head_librarian', 'librarian'])) {
            return redirect()->route('librarian.dashboard')
                ->with('success', 'Login successful! Welcome to Librarian Dashboard!');
        }

        return redirect()->intended(route('landing.page'))
            ->with('success', 'Login successful!');
    }

    // Failed login: insert into ApiLogs
    if ($apiLogs) {
        $apiLogs->insertOne([
            'type' => 'Login authenticate',
            'email' => $email,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'route' => '/login',
            'method' => 'POST',
            'status' => 'failed',
            'timestamp' => new \MongoDB\BSON\UTCDateTime()
        ]);
    }

    // Optional: also log to SecurityLogs
    if ($securityLogs) {
        $securityLogs->insertOne([
            'type' => 'failed_login',
            'email' => $email,
            'ip' => $ip,
            'status' => 'warning',
            'timestamp' => new \MongoDB\BSON\UTCDateTime()
        ]);
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->except('password'));
}


public function logout(Request $request)
{
    $email = auth()->check() ? auth()->user()->email : $request->session()->get('email', 'guest');
    $ip = $request->ip();
    $userAgent = $request->header('User-Agent');

    try {
        $mongo = new \MongoDB\Client(env('MONGO_DSN', 'mongodb://localhost:27017'));
        $db = $mongo->selectDatabase('Library360');
        $collection = $db->selectCollection('ApiLogs');

        $collection->insertOne([
            'type' => 'Logout',
            'email' => $email,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'route' => '/logout',
            'method' => 'POST',
            'status' => 'success',
            'timestamp' => new \MongoDB\BSON\UTCDateTime()
        ]);
    } catch (\Exception $e) {
        Log::error('Failed to log sign out: ' . $e->getMessage());
        // Optional: insert failed logout attempt
        $collection->insertOne([
            'type' => 'Logout',
            'email' => $email,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'route' => '/logout',
            'method' => 'POST',
            'status' => 'failed',
            'timestamp' => new \MongoDB\BSON\UTCDateTime()
        ]);
    }

    // Logout user and clear session
    auth()->logout();
    $request->session()->flush();

    return redirect('/login');
}


}
