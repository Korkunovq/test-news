<?php

namespace App\Providers;

use App\Repositories\CommentRepository;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\NewsRepositoryInterface;
use App\Repositories\Contracts\VideoPostRepositoryInterface;
use App\Repositories\NewsRepository;
use App\Repositories\VideoPostRepository;
use App\Services\CommentService;
use App\Services\NewsService;
use App\Services\VideoPostService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repositories
        $this->app->singleton(NewsRepositoryInterface::class, NewsRepository::class);
        $this->app->singleton(VideoPostRepositoryInterface::class, VideoPostRepository::class);
        $this->app->singleton(CommentRepositoryInterface::class, CommentRepository::class);

        // Services (реализации можно резолвить по классу)
        $this->app->singleton(NewsService::class);
        $this->app->singleton(VideoPostService::class);
        $this->app->singleton(CommentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
