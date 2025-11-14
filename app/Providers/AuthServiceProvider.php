<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Approval;
use App\Policies\ApprovalPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Approval::class => ApprovalPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}