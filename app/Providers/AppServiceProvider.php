<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Setting;
use App\Observers\BookObserver;
use App\Observers\BorrowingObserver;
use App\Observers\CategoryObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function ($view) {
            $view->with('appSettings', Setting::first());
        });

        Book::observe(BookObserver::class);
        Borrowing::observe(BorrowingObserver::class);
        Category::observe(CategoryObserver::class);
    }
}
