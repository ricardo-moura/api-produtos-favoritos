<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\ClienteRepository;
use App\Repositories\Contracts\ProdutoRepository;
use App\Repositories\Eloquent\EloquentClienteRepository;
use App\Repositories\Eloquent\EloquentProdutoRepository;

class RepositoriesProvider extends ServiceProvider
{
    public array $bindings = [
        ProdutoRepository::class => EloquentProdutoRepository::class,
        ClienteRepository::class => EloquentClienteRepository::class,
    ];
}
