<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Integracoes\ProdutosApi\FakeStore\FakeStoreApiService;
use App\Services\Integracoes\ProdutosApi\Interfaces\ProdutoApiServiceInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProdutoApiServiceInterface::class,
            FakeStoreApiService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
