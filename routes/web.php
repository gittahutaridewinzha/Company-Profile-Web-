<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\FileKatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JenisHunianController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriKatalogController;
use App\Http\Controllers\PageAboutController;
use App\Http\Controllers\PageBlogController;
use App\Http\Controllers\PageKatalogController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Portofoliopage;
use App\Http\Controllers\PortRuanganController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RevisiProjectController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\TimelineProjectController;
use App\Http\Controllers\WhychooseusController;
use App\Models\Katalog;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('/pageportofolio', Portofoliopage::class);
Route::get('/homepage', [HomeController::class, 'index']);

Route::resource('/portfolio', PortfolioController::class);

Route::get('/product', function () {
    return view('front-end.pages.product');
});

Route::get('/about', function () {
    return view('front-end.pages.about');
});

Route::middleware(['auth:customer'])->group(function () {
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
});

// Route untuk menampilkan form register
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');

// Route untuk pendaftaran Admin
Route::post('/register/admin', [RegisterController::class, 'registerAdmin'])->name('register.admin');

// Route untuk pendaftaran Designer
Route::post('/register/designer', [RegisterController::class, 'registerDesigner'])->name('register.designer');

// Menampilkan Form Login
Route::get('/login-admin', [RegisterController::class, 'showLoginForm'])->name('login');

// Proses Login Admin
Route::post('/login-admin/admin', [RegisterController::class, 'loginAdmin'])->name('login.admin');

// Proses Login Designer
Route::post('/login-admin/designer', [RegisterController::class, 'loginDesigner'])->name('login.designer');

Route::get('/detail-blog', function () {
    return view('front-end.pages.detail-blog');
});

Route::get('/detail-product', function () {
    return view('front-end.pages.detail-product');
});

Route::resource('/customer', CustomerController::class);
Route::get('/project/create/{customerId}', [ProjectController::class, 'create'])->name('project.create');
Route::post('/submit-rumah-impian', [ProjectController::class, 'submit'])->name('project.submit');
Route::resource('/page-katalog', PageKatalogController::class);
Route::resource('/contact', ContactController::class);
Route::resource('/blog', PageBlogController::class);
Route::resource('/about', PageAboutController::class);
Route::post('/project/{projectId}/send-message', [ChatController::class, 'sendMessage'])->name('chat.send');

Route::middleware(['admin'])->group(function () {
    Route::resource('/dashboard', DashboardController::class);
    Route::resource('/jenis-hunian', JenisHunianController::class);
    Route::resource('ruangan', RuanganController::class);

    Route::resource('/ruangan-porto', PortRuanganController::class);

    Route::resource('/kategori-katalog', KategoriKatalogController::class);
    Route::resource('/katalog', KatalogController::class);
    Route::resource('/file-katalog', FileKatalogController::class);
    Route::resource('/comparison', ComparisonController::class);
    Route::resource('/config', ConfigController::class);
    Route::resource('/admin-blog', BlogController::class);
    Route::resource('/admin-about-us', AboutUsController::class);
    Route::resource('/testimoni', TestimoniController::class);
    Route::resource('whychooseus', WhychooseusController::class);
    Route::resource('designer', DesignerController::class);
    Route::resource('/timeline', TimelineController::class);
});

Route::middleware(['admin', 'designer'])->group(function () {
    Route::resource('/dashboard', DashboardController::class);
    Route::resource('/projects', ProjectController::class);
    Route::get('/project/{id}/timeline', [TimelineProjectController::class, 'edit'])->name('projects.timeline.edit');
    Route::post('/project/{id}/timeline', [TimelineProjectController::class, 'update'])->name('projects.timeline.update');
    Route::get('projects/{project_id}/revisi/create', [RevisiProjectController::class, 'create'])->name('revisi.create');
    Route::post('projects/{project_id}/revisi', [RevisiProjectController::class, 'store'])->name('revisi.store');
    Route::get('projects/{project_id}/revisi', [RevisiProjectController::class, 'index'])->name('revisi.index');
    Route::post('revisi/{revisi_id}/upload', [RevisiProjectController::class, 'uploadFile'])->name('revisi.upload.store');
    Route::get('/project/{project}/chat', [ProjectController::class, 'chat'])->name('projects.chat');
    Route::post('/project/{project}/chat/send', [ProjectController::class, 'sendChat'])->name('projects.chat.send');
    Route::post('/project/{project_id}/upload-referensi', [ClientController::class, 'uploadReferensi'])->name('referensi.upload');
});

// Customer Login
Route::get('login', [CustomerController::class, 'showLoginForm'])->name('customer.login.form');
Route::post('login', [CustomerController::class, 'login'])->name('customer.login');
