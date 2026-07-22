<?php

use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\CirculationController;
use App\Http\Controllers\BookLivController;
use App\Http\Controllers\PatronHistoryController;
use App\Http\Controllers\MagazineController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApiLoggerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminDashController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\PatronController;
use App\Http\Controllers\BookCatalogController;
use App\Http\Controllers\BookHighController;
use App\Http\Controllers\SearchResController;
use App\Http\Controllers\GUtilizationTableController;
use DashboardController as GlobalDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\IndexModel;
use App\Http\Controllers\UserTableController;
use Illuminate\Support\Facades\Response;
use MongoDB\Client;
use App\Http\Controllers\RatingCommentController;
use MongoDB\BSON\ObjectId;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\L360\SystemStatusController;
use App\Models\BookLiv;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResetPasswordController as ControllersResetPasswordController;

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

/*
|--------------------------------------------------------------------------
| LOGIN PAGE (DEFAULT LANDING PAGE)
|--------------------------------------------------------------------------
| Make sure users land here first. '/' redirects to /login.
|--------------------------------------------------------------------------
*/

// Redirect root to login page
//L360.Account.Provider.patronmanagement
//'L360.Hold.ItemCirculate.Circulation'
//'L360.SearchEngine.IndexSearch.BookHigh'
//'L360.SearchEngine.Search.SearchRes'
//'L360.Biblio.Item.BookLive'
//'L360.Biblio.MARC.BOOKCATALOG'
//'L360.Account.Provider.SuperAdminDash'
//'L360.Patron.PatronHis.userAct'

Route::get('/', function () {
    return redirect()->route('login.page');
})->name('root.redirect');

// Actual login page with MongoDB data
Route::get('/login', function () {
    $db = mongoDb();
    $users = $db->users->find()->toArray();
    $book = $db->books->findOne();

    return view('L360.Index.login', [
        'users' => $users,
        'book'  => $book,
    ]);
})->name('login.page');

// Laravel Auth login handlers
Route::get('/auth/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [AuthController::class, 'logout']);
// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

/*
|--------------------------------------------------------------------------
| OTHER UI ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/landing', function () {
    return view('L360.Index.index');
})->name('landing.page');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/api/featured-books', [HomeController::class, 'fetchFeaturedBooks']);

Route::get('/search', function () {
    return view('L360.SearchEngine.Search.SearchRes');
})->name('search');

Route::get('/Transaction', function () {
    return view('L360.SearchEngine.Search.SearchRes');
})->name('Transaction');

Route::get('/patron', function () {
    return view('L360.Account.Provider.patronmanagement');
})->name('patron');

Route::get('/edit-profile.html', function () {
    return view('L360.Account.Edit.EditProfile');
})->name('edits');

Route::get('/circulation', function () {
    return view('L360.Hold.ItemCirculate.Circulation');
})->name('circulation');

Route::get('/reports', function () {
    return view('L360.Report.reportmodule');
})->name('reports');

/*
|--------------------------------------------------------------------------
| DASHBOARD & SYSTEM ROUTES
|--------------------------------------------------------------------------
*/
Route::put('/profile/update', [UserController::class, 'update'])->name('profile.update');
Route::post('/add-patron', [PatronController::class, 'store'])->name('add.patron');

Route::put('patrons/update/{id}', [PatronController::class, 'update'])->name('patrons.update');
Route::post('/catalog', [BookCatalogController::class, 'store']);
Route::post('/catalog/magazine', [MagazineController::class, 'store'])->name('magazine.store');
Route::post('/books', [BookLivController::class, 'store'])->name('books.store');

Route::get('/api/uptime', [DashboardController::class, 'getUptime']);
Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard');
Route::get('/user-stats', [DashboardController::class, 'getUserStats']);
Route::get('/db-stats', [DashboardController::class, 'getDatabaseStats']);
Route::get('/api/system-alerts', [DashboardController::class, 'getSystemAlerts'])->name('system.alerts');
Route::get('/system-alerts', [SystemStatusController::class, 'checkSystemAlerts']);

/*
|--------------------------------------------------------------------------
| CIRCULATION & RESERVATION ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/validate-checkout', [LibraryController::class, 'validateCheckout']);
Route::post('/checkout/checkin', [CirculationController::class, 'checkin'])->name('checkout.checkin');
Route::get('/api/quick-checkin/list', [CirculationController::class, 'getCheckedOutItems']);
Route::post('/api/checkin', [CirculationController::class, 'checkin']);
Route::post('/renew-item', [CirculationController::class, 'renewItem']);
Route::post('/reservation/place', [CirculationController::class, 'place']);
Route::get('/reservation/list', [CirculationController::class, 'list']);
Route::post('/reservation/cancel', [CirculationController::class, 'cancel']);
Route::post('/reservation/confirm', [CirculationController::class, 'confirm']);
Route::post('/check-reservation-eligibility', [CirculationController::class, 'checkEligibility']);
Route::post('/reservations', [CirculationController::class, 'create']);
Route::post('/reservations/claim', [CirculationController::class, 'claim']);
Route::get('/api/reserved-items', [CirculationController::class, 'getReservedItems']);
Route::get('/api/circulation-logs', [CirculationController::class, 'getCirculationLogs']);
Route::get('/api/checked-out-items', [CirculationController::class, 'QuickRenew']);
Route::post('/renew-item', [CirculationController::class, 'renewItem']);

/*
|--------------------------------------------------------------------------
| BOOK DISPLAY, RATINGS, COMMENTS
|--------------------------------------------------------------------------
*/
Route::get('/BookHigh/{title}', [BookHighController::class, 'show'])->name('BookHigh');
Route::get('/api/book/{title}', [BookHighController::class, 'getBookData']);
Route::get('/api/books', [SearchResController::class, 'fetchBooks']);
Route::post('/rating-comments', [RatingCommentController::class, 'store'])->middleware('auth');
Route::post('/reservations/place', [ReservationController::class, 'place']);
Route::get('/BookHigh/{title}', [BookHighController::class, 'show'])->name('books.high');

/*
|--------------------------------------------------------------------------
| API, FILES, AND IMAGE HANDLERS
|--------------------------------------------------------------------------
*/
Route::get('/api/stats', [ApiLoggerController::class, 'getApiStats']);
Route::delete('/patrons/{id}', [PatronController::class, 'destroy'])->name('patrons.destroy');
Route::post('/checkout/confirm', [CirculationController::class, 'confirmCheckout']);
Route::get('/api/books', [SearchResController::class, 'fetchBooks']);

Route::get('/storage/book_covers/{filename}', function ($filename) {
    $path = storage_path('app/public/book_covers/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    $mime = mime_content_type($path);
    return Response::make(file_get_contents($path), 200)
        ->header('Content-Type', $mime);
});

// Upload book image to GridFS
Route::post('/books/upload-image', function (Request $request) {
    $request->validate([
        'image'   => 'required|image|max:10240',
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

//NOTIFICATIONS
// routes/web.php
Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'getNotifications'])->name('notifications.get');
    Route::get('/count', [NotificationController::class, 'getNotificationCount'])->name('notifications.count');
});



//ROUTETOLIBDASH
// Add this route to your web.php file
Route::get('/librarian-dashboard', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    $user = Auth::user();

    // Security check - only allow librarians
    if (!in_array($user->category, ['head_librarian', 'librarian'])) {
        abort(403, 'Access denied. Librarian access only.');
    }

    return view('L360.Account.Provider.LibrarianDash');
})->middleware('auth')->name('librarian.dashboard');




//SUPERADMIN
Route::get('/super-admin/borrowed-stats', [SuperAdminDashController::class, 'getBorrowedStats']);
Route::get('/super-admin/reserved-stats', [SuperAdminDashController::class, 'getReservedStats']);
Route::get('/super-admin/returned-stats', [SuperAdminDashController::class, 'getReturnedStats']);
Route::get('/super-admin/reserved-stats-alltime', [SuperAdminDashController::class, 'getReservedStatsAllTime']);
Route::get('/super-admin/borrowed-stats-alltime', [SuperAdminDashController::class, 'getBorrowedStatsAllTime']);
Route::get('/super-admin/returned-stats-alltime', [SuperAdminDashController::class, 'getReturnedStatsAllTime']);
//UTIL
Route::get('/api/utilization-data', [GUtilizationTableController::class, 'getUtilizationData']);
Route::get('/api/college-utilization', [GUtilizationTableController::class, 'getCollegeUtilization']);

//LIB
Route::get('/catalog/count', [BookCatalogController::class, 'getCatalogCount']);
Route::get('/library/borrowed-reserved', [BookCatalogController::class, 'getBorrowedAndReservedTotal']);



//RESETPASS
Route::get('/reset-password', function () {
    return view('L360.Account.Edit.resetpass');
})->name('password.reset.custom');



Route::get('/test-book-image', function () {
    $db = mongoDb();
    $book = $db->books->findOne();

    return $book['image_gridfs_id'] ?? 'No GridFS ID set';
});

//routeforcontroller
// Test routes to check if controller works
Route::get('/test-reset-controller', [ResetPasswordController::class, 'test']);
Route::get('/debug-test', function() {
    return response()->json([
        'status' => 'success',
        'message' => 'Debug route is working!',
        'timestamp' => now()
    ]);
});

// Your reset password page
Route::get('/reset-password', function () {
    return view('L360.Account.Edit.resetpass');
})->name('password.reset.custom');

// Password reset API routes
Route::post('/reset-password/verify', [ResetPasswordController::class, 'verifyAndReset'])
    ->name('password.reset.verify');

Route::post('/reset-password/librarian-request', [ResetPasswordController::class, 'librarianRequest'])
    ->name('password.librarian.request');


//SUPPERADMIN

// routes/api.php
Route::middleware(['auth'])->group(function () {
    Route::get('/user/current', [PatronController::class, 'getCurrentUser']);
    Route::post('/user/update-last-active', [PatronController::class, 'updateLastActive']);
    Route::post('/user/set-offline', [PatronController::class, 'setOffline']);
});


//loginroutsupa
Route::get('/superadmin/dashboard', function () {
    return view('L360.Account.Provider.SuperAdminDash');
})->name('superadmin.dashboard')->middleware('auth');



//APICOUNTSUPAAA
Route::get('/stats/api-count', [ApiLoggerController::class, 'getTotalApiLogs']);


//AUDITLOGSSUPAADMIN
Route::get('/audit-logs/list', [ApiLoggerController::class, 'getAuditLogs']);


//THREATSCOUNT


// Security routes
Route::get('/security/status', [SecurityController::class, 'getSecurityStatus']);
Route::get('/security/logs', [SecurityController::class, 'getSecurityLogs']);


//logoutlibdash
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//USERHIS
// Patron History Routes - for currently logged-in user
Route::get('/my-borrowing-history', [PatronHistoryController::class, 'show'])
    ->name('patron.history.my');

// API Routes for patron history
Route::prefix('api')->group(function () {
    Route::get('/my-borrowing-history', [PatronHistoryController::class, 'getPatronHistory']);
});


//INDEX
Route::get('/dashboard', function () {
    return view('L360.Index.index');
})->name('dashboard');


//PROFILE

Route::get('/profile/edit', [UserController::class, 'edit'])->name('profile.edit');
Route::put('/profile/update', [UserController::class, 'update'])->name('profile.update');


//PROFILEPIC
Route::get('/user-profile-image', function() {
    $user = Auth::user();
    if (!$user || !$user->profile_picture) {
        abort(404);
    }

    // Extract filename from URL
    $filename = basename($user->profile_picture);
    $path = storage_path('app/public/profile-pictures/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('user.profile.image');


//CATALOGTOBOOKLIV
Route::get('/book-live', function () {
    return view('L360.Biblio.Item.BookLive');
})->name('L360.Biblio.Item.BookLive');

//BOOKLIVTOCATALOG
Route::get('/book-catalog', function () {
    return view('L360.Biblio.MARC.BOOKCATALOG');
})->name('L360.Biblio.MARC.BOOKCATALOG');


//BOOKCATALOGTOLIBDASH


//LIBDASHTOLOGIN


//CATALOGBUTTON
Route::get('/catalog', function () {
    return view('L360.Biblio.MARC.BOOKCATALOG');
})->name('catalog');



//USERTABLEROUTE
Route::get('/users/all', [UserTableController::class, 'getAllUsers'])->name('users.all');
Route::get('/users/stats', [UserTableController::class, 'getUserStats'])->name('users.stats');
Route::get('/users/{patronId}/details', [UserTableController::class, 'getUserDetails'])->name('users.details');
Route::put('/users/{patronId}/status', [UserTableController::class, 'updateStatus'])->name('users.updateStatus');
Route::delete('/users/{patronId}', [UserTableController::class, 'destroy'])->name('users.destroy');
