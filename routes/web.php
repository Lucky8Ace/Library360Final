<?php
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatronController;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use MongoDB\Client;
use MongoDB\BSON\ObjectId;


/*
|--------------------------------------------------------------------------
| MongoDB & UI Routes
|--------------------------------------------------------------------------
| Routes for testing MongoDB connection, fetching users, and uploading
| and retrieving book images via GridFS.
|--------------------------------------------------------------------------
*/

// Helper to get MongoDB database
function mongoDb()
{
    $client = new Client("mongodb://root:newpassword123@127.0.0.1:27017/admin");
    return $client->selectDatabase('db_360');
}

// Fetch all users and the first book, pass to view
Route::get('/', function () {
    $db = mongoDb();

    $users = $db->users->find()->toArray();
    $book = $db->books->findOne(); // first book

    return view('L360.Account.Provider.patronmanagement', [
    'users' => $users,
    'book'  => $book,
    ]);

});




// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');





Route::get('/landing', function () {
    return view('L360.Index.index'); // assuming your file is landing.blade.php
})->name('landing.page');

Route::get('/home', function () {
    return view('L360.Index.index'); // assuming your file is landing.blade.php
})->name('home');

Route::get('/search', function () {
    return view('L360.SearchEngine.Search.SearchRes');
})->name('search');


Route::get('/Transaction', function () {
    return view('L360.SearchEngine.Search.SearchRes');
})->name('Transaction');



Route::get('/patron', function () {
    return view(view: 'L360.Account.Provider.patronmanagement');
})->name('patron');

Route::get('/edit-profile.html', function () {
    return view('L360.Account.Edit.EditProfile');
})->name('edits');

Route::get('/circulation', function () {
    return view(view: 'L360.Hold.ItemCirculate.Circulation');
})->name('circulation');


Route::get('/reports', function () {
    return view(view: 'L360.Report.reportmodule');
})->name('reports');

Route::post('/profile/update', [UserController::class, 'update'])->name('profile.update');
Route::post('/add-patron', [PatronController::class, 'store'])->name('add.patron');


// In web.php

Route::put('patrons/update/{id}', [PatronController::class, 'update'])->name('patrons.update');







// Upload book image to GridFS and link to book document
Route::post('/books/upload-image', function (Request $request) {
    $request->validate([
        'image'   => 'required|image|max:10240', // max 10MB
        'book_id' => 'required|string',
    ]);

    $db = mongoDb();
    $bucket = $db->selectGridFSBucket();

    $imageFile = $request->file('image');
    $stream = fopen($imageFile->getRealPath(), 'rb');
    $fileId = $bucket->uploadFromStream($imageFile->getClientOriginalName(), $stream);
    fclose($stream);

    $db->books->updateOne(
        ['_id' => new ObjectId($request->input('book_id'))],
        ['$set' => ['image_gridfs_id' => $fileId]]
    );

    return back()->with('success', 'Image uploaded successfully!');
});

// Fetch book image from GridFS
Route::get('/books/image/{id}', function ($id) {
    $db = mongoDb();
    $bucket = $db->selectGridFSBucket();

    try {
        $objectId = new ObjectId($id);

        $stream = fopen('php://memory', 'w+');
        $bucket->downloadToStream($objectId, $stream);
        rewind($stream);
        $contents = stream_get_contents($stream);
        fclose($stream);

        return response($contents, 200)->header('Content-Type', 'image/jpeg');
    } catch (\Exception $e) {
        abort(404, 'Image not found.');
    }
});

// Shortcut route to display book cover images
Route::get('/book-cover/{id}', function ($id) {
    $db = mongoDb();
    $bucket = $db->selectGridFSBucket();

    try {
        $objectId = new ObjectId($id);

        $stream = $bucket->openDownloadStream($objectId);
        $contents = stream_get_contents($stream);
        fclose($stream);

        return response($contents, 200)->header('Content-Type', 'image/jpeg');
    } catch (\Exception $e) {
        abort(404, 'Image not found.');
    }
});

// Tinker-friendly snippet to test if a book has a GridFS image
Route::get('/test-book-image', function () {
    $db = mongoDb();
    $book = $db->books->findOne();

    return $book['image_gridfs_id'] ?? 'No GridFS ID set';
});



/*
*********DEFAULT LARAVEL ROUTE************

Route::get('/', function () {
    return view('welcome');
});
*/

/*This is for testing purposes only.
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::post('/update-patron/{id}', [PatronController::class, 'update'])->name('update.patron');
});
//UI test
Route::get('/', [uiTESTcontroller::class, 'index'])->name('homeTEST');

//UI to MongoDB test - create a user
Route::get('/test-mongo', function() {
    $user = uiTEST::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('secret'),
        'role' => 'admin',
        'status' => 'active',
        'created_at' => now(),
    ]);

    return response()->json($user);
});

//Test MongoDB connection and fetch created user
Route::get('/test-connection', function () {
    $users = \App\Models\uiTEST::all();
    dd($users);
});

//Test raw MongoDB connection
Route::get('/test-mongo-raw', function () {
    $client = new Client("mongodb://root:newpassword123@127.0.0.1:27017/admin");
    $db = $client->selectDatabase('db_360');
    $users = $db->users->find()->toArray();
    dd($users);
});
*/
