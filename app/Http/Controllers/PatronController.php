<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash; // make sure to include this
use Illuminate\Http\Request;
use App\Models\User;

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

        return response()->json([
            'success' => true,
            'message' => 'Patron added successfully!',
            'data' => $patron
        ]);
    }
}
