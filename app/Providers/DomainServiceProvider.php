<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\ProductRepositoryEloquent;

class DomainServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            ProductRepository::class,
            ProductRepositoryEloquent::class
        );
    }

    public function boot()
    {
        //
    }
}
