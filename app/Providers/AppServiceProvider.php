<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // تعيين طول الحقول النصية
        Schema::defaultStringLength(191);

        // تحقق من وجود الإعدادات في الكاش
        $settings = Cache::remember('site_settings', 3600, function () {
            return Setting::first();  // تخزين الإعدادات في الكاش لمدة ساعة واحدة (3600 ثانية)
        });

        $footerProducts = Cache::remember('site_products', 3600, function () {
            return  Product::where('status', 1)->latest()->take(7)->get();
        });

        // مشاركة الإعدادات مع الـ views
        View::share([
            'settings' => $settings,
            'footerProducts' => $footerProducts,
        ]);
    }
}
