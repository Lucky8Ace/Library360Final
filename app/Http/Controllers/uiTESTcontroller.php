<?php

namespace App\Http\Controllers;

use App\Models\uiTEST;

class uiTESTcontroller extends Controller
{
    public function index()
    {
        // fetch TEST users from MongoDB
        $users = uiTEST::all();

        return view('uiTEST.index', compact('users'));
    }
}
