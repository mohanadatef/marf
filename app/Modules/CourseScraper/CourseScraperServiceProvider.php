<?php

namespace App\Modules\CourseScraper;

use App\Modules\CourseScraper\Services\AIServiceInterface;
use App\Modules\CourseScraper\Services\GeminiAIService;
use App\Modules\CourseScraper\Services\MockAIService;
use App\Modules\CourseScraper\Services\YouTubeService;
use Illuminate\Support\ServiceProvider;

class CourseScraperServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the interface for AI Service (Gemini with Mock fallback)
        $this->app->singleton(AIServiceInterface::class, function ($app) {
            return new GeminiAIService();
        });

        // Register YouTube service with dependency injection
        $this->app->singleton(YouTubeService::class, function ($app) {
            return new YouTubeService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Any specialized bootstrap logic (migrations, commands, etc.) could go here
        // If we want routes for this module:
        // $this->loadRoutesFrom(__DIR__.'/routes.php');
    }
}
