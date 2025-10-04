<?php
namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\StrategyInterface;
use App\Services\Strategies\DCAStrategy;
use App\Services\Strategies\GridStrategy;
class AppServiceProvider extends ServiceProvider
{

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $userProvider = null;
            try {
                $userProvider = auth('admin')->user();
            } catch (\Throwable $e) {
                $userProvider = auth()->user();
            }

            $view->with('userProvider', $userProvider);
        });
    }

    // public function register()
    // {
    //     $this->app->bind(StrategyInterface::class, DCAStrategy::class);
    //     $this->app->bind(StrategyInterface::class, GridStrategy::class);
    // }

}
