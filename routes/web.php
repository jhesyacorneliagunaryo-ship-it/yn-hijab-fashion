
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\SitePageController;
use App\Http\Controllers\SiteSettingController;
use App\Models\AdminProfile;
use App\Models\AdminActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Middleware\EnsureAdminLoggedIn;


 // WEBSITE PENGUNJUNG: bebas diakses tanpa login
Route::get('/', [ProductController::class, 'catalog'])->name('home');

// HALAMAN ABOUT: bisa diakses tanpa login
Route::get('/about', [SitePageController::class, 'about'])->name('about');

// HALAMAN COLLECTION, WHY US, DAN CONTACT
Route::get('/collection', [\App\Http\Controllers\ProductController::class, 'collection'])->name('collection');
Route::get('/why-us', [SitePageController::class, 'whyUs'])->name('why-us');
Route::get('/contact', [SitePageController::class, 'contact'])->name('contact');
Route::get('/owner', [SitePageController::class, 'owner'])->name('owner');


// FORM LOGIN ADMIN: bisa diakses sebelum login
Route::get('/admin/login', function () {
    return view('admin-login');
})->name('admin.login.form');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $admin = AdminProfile::first();
    $validLogin = $admin
        ? ($credentials['email'] === $admin->email && Hash::check($credentials['password'], $admin->password))
        : ($credentials['email'] === config('admin.email') && $credentials['password'] === (string) config('admin.password'));

    if ($validLogin) {
        $request->session()->regenerate();
        $request->session()->put([
            'admin_logged_in' => true,
            'admin_name' => $admin->name ?? 'Administrator',
            'admin_email' => $admin->email ?? config('admin.email'),
        ]);

        return redirect('/admin/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
})->name('admin.login');

// SEMUA HALAMAN ADMIN: wajib login
Route::middleware([EnsureAdminLoggedIn::class])
    ->prefix('admin')
    ->group(function () {

    Route::get('/dashboard', function () {
    return view('admin-dashboard', ['activities' => AdminActivity::latest()->limit(15)->get()]);
})->name('admin.dashboard');
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    Route::get('/profiles', [ProfileController::class, 'index']);
    Route::get('/profiles/create', [ProfileController::class, 'create']);
    Route::post('/profiles', [ProfileController::class, 'store']);
    Route::get('/profiles/{profile}/edit', [ProfileController::class, 'edit']);
    Route::put('/profiles/{profile}', [ProfileController::class, 'update']);
    Route::delete('/profiles/{profile}', [ProfileController::class, 'destroy']);

    Route::get('/content', [SiteContentController::class, 'index'])->name('admin.content.index');
    Route::get('/content/create', [SiteContentController::class, 'create'])->name('admin.content.create');
    Route::post('/content', [SiteContentController::class, 'store'])->name('admin.content.store');
    Route::get('/content/{content}/edit', [SiteContentController::class, 'edit'])->name('admin.content.edit');
    Route::put('/content/{content}', [SiteContentController::class, 'update'])->name('admin.content.update');
    Route::delete('/content/{content}', [SiteContentController::class, 'destroy'])->name('admin.content.destroy');
    Route::get('/settings', [SiteSettingController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/settings', [SiteSettingController::class, 'update'])->name('admin.settings.update');
    Route::get('/account', [AdminProfileController::class, 'edit'])->name('admin.account.edit');
    Route::put('/account', [AdminProfileController::class, 'update'])->name('admin.account.update');

});

// Logout admin
Route::post('/admin/logout', function (Request $request) {
    $request->session()->forget('admin_logged_in');
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login.form');
})->name('admin.logout');
