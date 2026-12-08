<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Seo;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Smtp;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Only attempt a DB lookup if the smtp table actually exists
        if (Schema::hasTable((new Smtp)->getTable())) {
            try {
                $smtp = Smtp::where('mailer', 'smtp')->first();
            } catch (\Throwable $e) {
                // If something goes wrong (e.g. DB not yet configured), skip override
                $smtp = null;
            }

            if ($smtp) {
                // override the mailer
                config(['mail.default' => $smtp->mailer]);

                // override the smtp mailer settings
                config([
                    'mail.mailers.smtp.transport'  => 'smtp',
                    'mail.mailers.smtp.host'       => $smtp->host,
                    'mail.mailers.smtp.port'       => $smtp->port,
                    'mail.mailers.smtp.encryption' => $smtp->encryption,
                    'mail.mailers.smtp.username'   => $smtp->user_name,
                    'mail.mailers.smtp.password'   => $smtp->password,
                ]);

                // override global “from” address
                config([
                    'mail.from.address' => $smtp->user_name,
                    'mail.from.name'    => config('app.name'),
                ]);
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        // Setting ডেটা শেয়ার
        $settings = Setting::first();
        view()->share('setting', $settings);

        // SEO ডেটা শেয়ার
        $seo = Seo::first();
        view()->share('seo', $seo);
        
        View::composer('*', function ($view) {
            $view->with('faqs', Faq::take(3)->get());
            $featuredProducts = Product::where('featured', 1)
                ->with('colors') 
                ->oldest()
                ->take(6)
                ->get();

            $view->with('featured', $featuredProducts);
        });

        // Categories ডেটা শেয়ার (with relations)
        $categories = Category::with('subcategories.childCategories')->withCount('products')->get();
        view()->share('categories', $categories);

        // Super-admin অটো সব permission পাবে — নতুন permission বানালেই super-admin role-এ যোগ হয়ে যাবে,
        // আলাদা করে Role Permission পেজে গিয়ে টিক দিতে হবে না
        Permission::created(function (Permission $permission) {
            try {
                $role = Role::where('name', 'super-admin')
                    ->where('guard_name', $permission->guard_name)
                    ->first();

                if ($role && ! $role->hasPermissionTo($permission)) {
                    $role->givePermissionTo($permission);
                }
            } catch (\Throwable $e) {
                // Observer-এর ভুলে permission বানানো আটকাবে না
            }
        });
    }

    



}
