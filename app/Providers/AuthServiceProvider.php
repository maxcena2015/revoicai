<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Domain\User\Model\Team::class => \App\Domain\User\Policy\TeamPolicy::class,
        \App\Domain\Job\Model\Job::class => \App\Domain\Job\Policy\JobPolicy::class,
        \App\Domain\Job\Model\JobListing::class => \App\Domain\Job\Policy\JobListingPolicy::class,
        \App\Domain\Job\Model\Prompt::class => \App\Domain\Job\Policy\PromptPolicy::class,
        \App\Domain\Job\Model\OutputFieldExtend::class => \App\Domain\Job\Policy\OutputFieldExtendPolicy::class,
        \App\Domain\Job\Model\OutputBlacklist::class => \App\Domain\Job\Policy\OutputBlacklistPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
