<?php

declare(strict_types=1);

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Content Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [PageController::class, 'serviceSingle'])->name('service.show');
Route::get('/service-single', [PageController::class, 'serviceSingle'])->name('service.single');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog-single', [PageController::class, 'blogSingle'])->name('blog.single');
Route::get('/chef', [PageController::class, 'chef'])->name('chef');
Route::get('/chef-single', [PageController::class, 'chefSingle'])->name('chef.single');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/image-gallery', [PageController::class, 'imageGallery'])->name('image.gallery');
Route::get('/video-gallery', [PageController::class, 'videoGallery'])->name('video.gallery');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/404', fn () => response()->view('errors.404', [], 404))->name('not-found');

// Form Submissions (with rate limiting)
Route::post('/contact/submit', [PageController::class, 'submitContact'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

Route::post('/newsletter/submit', [PageController::class, 'submitNewsletter'])
    ->middleware('throttle:5,1')
    ->name('newsletter.submit');

// Legacy .php URL redirects for backward compatibility
Route::get('/index.php', fn () => redirect()->route('home', [], 301));
Route::get('/{page}.php', function (string $page) {
    return match ($page) {
        'about', 'services', 'service-single', 'blog', 'blog-single',
        'chef', 'chef-single', 'pricing', 'testimonials',
        'image-gallery', 'video-gallery', 'faqs', 'contact' => redirect('/' . $page, 301),
        default => abort(404),
    };
})->where('page', '[a-z0-9\-]+');
