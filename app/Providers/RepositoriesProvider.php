<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Eloquent\EloquentClienteRepository;
use App\Repositories\Eloquent\EloquentProdutoRepository;
use App\Repositories\Interfaces\ClienteRepositoryInterface;
use App\Repositories\Interfaces\ProdutoRepositoryInterface;

class RepositoriesProvider extends ServiceProvider
{
    public array $bindings = [
        ClienteRepositoryInterface::class => EloquentClienteRepository::class,
        ProdutoRepositoryInterface::class => EloquentProdutoRepository::class,
    ];
}
