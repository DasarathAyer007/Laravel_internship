<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Gate::define('edit-product', function (User $user, Product $product) {

            return $user->id === $product->user_id||$user->role=='admin';

        });
         Gate::define('delete-product', function (User $user, Product $product) {
            return $user->id === $product->user_id||$user->role=='admin';

        });
          Gate::define('add-product', function (User $user) {
            return $user->role=='customer'||$user->role=='admin';

        });
    }
}
