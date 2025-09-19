<?php

namespace App\Providers;

use App\Models\Inmueble;
use App\Policies\InmueblePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Inmueble::class => InmueblePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
