<?php

use Illuminate\Support\Facades\Route;

// Frontend Controllers
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\FrontendController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\LanguageController;
use App\Http\Controllers\Front\ReviewController;
use App\Http\Controllers\Front\CompareController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Models\Category;
use App\Models\Product;

// User Controller
use App\Http\Controllers\User\SellController;
use App\Http\Controllers\User\OrderController;

// SSLCommerz Payment Controller
use App\Http\Controllers\SslcommerzController;

// bKash Payment Controller
use App\Http\Controllers\BkashController;

// Sitemap Package
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
require __DIR__.'/admin-dashboard.php';
require __DIR__.'/user.php';

// ভাষা বদলানো — হেডারের ভাষা সিলেক্টর থেকে (সেশনে সেভ হবে)
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::group([], function () {

    // Homepage
    Route::get('/', [FrontendController::class, 'index'])->name('index');
    Route::get('/about', [FrontendController::class, 'About'])->name('about');
    Route::get('/contact', [FrontendController::class, 'Contact'])->name('contact');

    // Product Details
    Route::get('/products/{slug}', [FrontendController::class, 'product_details'])->name('product.details');
    Route::get('/product-quick-view/{id}', [FrontendController::class, 'productQuickView']);

    // Cart Routes
    Route::post('/add-to-cart', [CartController::class, 'addToCartQV'])->name('add.to.cart.quickview');
    Route::get('/cart/items', [CartController::class, 'getCartItems'])->name('cart.items');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.view');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{rowId}', [CartController::class, 'destroy'])->name('cart.remove');

    // Checkout Routes (User must be logged in)
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.submit');
        // Invoice page after payment success
    Route::get('/order/invoice/{transaction_id}', [CheckoutController::class, 'invoice'])->name('order.invoice');
    // Submit bank transaction ID for Bank Transfer orders
    Route::post('/order/bank-trx/{transaction_id}', [CheckoutController::class, 'submitBankTrxId'])->name('order.bank-trx');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // SSLCommerz Callback Routes (No auth middleware)
    Route::controller(SslcommerzController::class)
        ->prefix('sslcommerz')
        ->name('sslc.')
        ->group(function () {
            Route::post('success', 'success')->name('success');
            Route::post('failure', 'failure')->name('failure');
            Route::post('cancel', 'cancel')->name('cancel');
            Route::post('ipn', 'ipn')->name('ipn');
        });

    // bKash Callback Route (No auth middleware)
    Route::controller(BkashController::class)
        ->prefix('bkash')
        ->name('bkash.')
        ->group(function () {
            Route::get('callback', 'callback')->name('callback');
        });

    // Search & Compare
    Route::get('/search-result/{query}', [FrontendController::class, 'fullSearch'])->name('search.page');
    Route::get('/ajax-search', [FrontendController::class, 'ajaxSearch'])->name('ajax.search');
    Route::get('/compare', [CompareController::class, 'viewCompare'])->name('compare.page');
    Route::get('/add-to-compare/{id}', [CompareController::class, 'addToCompare'])->name('compare.add');
    Route::get('/compare/remove/{id}', [CompareController::class, 'removeFromCompare'])->name('compare.remove');

    // Wishlist & Reviews
    Route::get('/wishlist', [ReviewController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/remove', [ReviewController::class, 'remove'])->name('wishlist.remove');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/add/wishlist/{id}', [ReviewController::class, 'addWishlist'])->name('wishlist.add');
    Route::post('/steadfast/webhook', [AdminHomeController::class, 'handleSteadfastWebhook']);

    // Static pages
    Route::get('/new', [FrontendController::class, 'new'])->name('new');
    Route::get('/trending-products', [FrontendController::class, 'trendingProducts'])->name('trending.products');
    Route::get('/featured-products', [FrontendController::class,'featuredProducts'])->name('featured.products');
    Route::get('/top-rated-products', [FrontendController::class, 'topRatedProducts'])->name('top.rated.products');
    Route::get('/popular-products', [FrontendController::class, 'popularProducts'])->name('popular.products');
    // Sitemap বানানো (পণ্য + ক্যাটাগরি সহ) — /sitemap.xml আর /generate-sitemap দুই রাউটেই একইটা
    $buildSitemap = function () {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')->setLastModificationDate(now())->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(1.0))
            ->add(Url::create('/about')->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.8))
            ->add(Url::create('/contact')->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.8))
            ->add(Url::create('/new')->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7))
            ->add(Url::create('/trending-products')->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7))
            ->add(Url::create('/featured-products')->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7))
            ->add(Url::create('/top-rated-products')->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7))
            ->add(Url::create('/popular-products')->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7));

        foreach (Category::all() as $category) {
            $sitemap->add(Url::create('/'.$category->category_slug)->setLastModificationDate($category->updated_at)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.8));
        }

        foreach (Product::where('status', 1)->get() as $product) {
            $sitemap->add(Url::create('/products/'.$product->product_slug)->setLastModificationDate($product->updated_at)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7));
        }

        return $sitemap;
    };

    // Sitemap XML — Google এখান থেকে পড়ে (catch-all slug রাউটের আগে থাকতে হবে)
    // Content-Type স্পষ্টভাবে application/xml — Google-এর sitemap reader ভুল টাইপ পেলে পড়ে না
    Route::get('/sitemap.xml', function () use ($buildSitemap) {
        return response($buildSitemap()->render(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    });

    // Sitemap ফাইল বানানো (হাতে চালানোর জন্য)
    Route::get('/generate-sitemap', function () use ($buildSitemap) {
        $buildSitemap()->writeToFile(public_path('sitemap.xml'));

        return 'Sitemap generated!';
    });

    // Brand অনুযায়ী product list
    Route::get('/brand-products/{slug}', [FrontendController::class, 'brandProducts'])->name('brand.products');

    // Catch-all slug route (must be last)
    Route::get('{slug}', [FrontendController::class, 'slugHandler'])->name('slug.handler');
});




// Route::get('/service', [FrontendController::class, 'service'])->name('service');
// Route::get('/team', [FrontendController::class, 'team'])->name('team');
// Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
// Route::post('/contact-submit', [FrontendController::class, 'contact_submit'])->name('contact.submit');
// Route::get('/projects', [FrontendController::class, 'project'])->name('projects');
// Route::get('/projects/{project}', [FrontendController::class, 'project_details'])->name('projects.details');



