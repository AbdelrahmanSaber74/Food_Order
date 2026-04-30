<?php

namespace App\Providers;

use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Listeners\ProcessPaymentListener;
use App\Listeners\SendOrderNotificationListener;
use App\Models\Food;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use App\Policies\FoodPolicy;
use App\Policies\OrderPolicy;
use App\Policies\RestaurantPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\UserPolicy;
use App\Repositories\CategoryRepository;
use App\Repositories\FoodRepository;
use App\Services\FileUploadService;
use App\Services\InvoiceService;
use App\Services\ReportService;
use App\Services\WalletService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FoodRepository::class);
        $this->app->singleton(CategoryRepository::class);
        $this->app->singleton(FileUploadService::class);
        $this->app->singleton(WalletService::class);
        $this->app->singleton(InvoiceService::class);
        $this->app->singleton(ReportService::class);
    }

    public function boot(): void
    {
        $this->registerPolicies();
        $this->registerEvents();
        $this->registerRateLimiters();
    }

    private function registerPolicies(): void
    {
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Restaurant::class, RestaurantPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Food::class, FoodPolicy::class);
    }

    private function registerEvents(): void
    {
        Event::listen(OrderPlaced::class, ProcessPaymentListener::class);
        Event::listen(OrderPlaced::class, SendOrderNotificationListener::class);
        Event::listen(OrderStatusUpdated::class, SendOrderNotificationListener::class);
    }

    private function registerRateLimiters(): void
    {
        RateLimiter::for('login', fn(Request $request) =>
            Limit::perMinute(5)->by($request->ip())
        );

        RateLimiter::for('api', fn(Request $request) =>
            Limit::perMinute(60)->by($request->user()?->id ?: $request->ip())
        );

        RateLimiter::for('webhook', fn(Request $request) =>
            Limit::perMinute(100)->by($request->ip())
        );
    }
}
