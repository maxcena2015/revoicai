<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->singleton('user-repository', \App\Domain\User\Repository\UserRepository::class);
        $this->app->singleton('user-service', \App\Domain\User\Service\UserService::class);
        $this->app->singleton('team-service', \App\Domain\User\Service\TeamService::class);
        $this->app->singleton('team-credit-service', \App\Domain\User\Service\TeamCreditService::class);
        $this->app->singleton('team-credit-repository', \App\Domain\User\Repository\TeamCreditRepository::class);
        $this->app->singleton('membership-service', \App\Domain\User\Service\MembershipService::class);
        $this->app->singleton('job-repository', \App\Domain\Job\Repository\JobRepository::class);
        $this->app->singleton('job-service', \App\Domain\Job\Service\JobService::class);
        $this->app->singleton('job-item-service', \App\Domain\Job\Service\JobItemService::class);
        $this->app->singleton('prompt-repository', \App\Domain\Job\Repository\PromptRepository::class);
        $this->app->singleton('prompt-service', \App\Domain\Job\Service\PromptService::class);
        $this->app->singleton('prompt-default-text-repository', \App\Domain\Job\Repository\PromptDefaultTextRepository::class);
        $this->app->singleton('prompt-default-text-service', \App\Domain\Job\Service\PromptDefaultTextService::class);
        $this->app->singleton('job-prompt-service', \App\Domain\Job\Service\JobPromptService::class);
        $this->app->singleton('excel-import-service', \App\Domain\Job\Service\ExcelImportService::class);
        $this->app->singleton('output-format-repository', \App\Domain\Job\Repository\OutputFormatRepository::class);
        $this->app->singleton('output-format-service', \App\Domain\Job\Service\OutputFormatService::class);
        $this->app->singleton('output-field-service', \App\Domain\Job\Service\OutputFieldService::class);
        $this->app->singleton('output-field-extend-service', \App\Domain\Job\Service\OutputFieldExtendService::class);
        $this->app->singleton('output-blacklist-service', \App\Domain\Job\Service\OutputBlacklistService::class);
        $this->app->singleton('output-blacklist-repository', \App\Domain\Job\Repository\OutputBlacklistRepository::class);
        $this->app->singleton('job-listing-service', \App\Domain\Job\Service\JobListingService::class);
        $this->app->singleton('job-listing-repository', \App\Domain\Job\Repository\JobListingRepository::class);
        $this->app->singleton('free-listing-service', \App\Domain\FreeListing\Service\FreeListingService::class);
        $this->app->singleton('free-listing-repository', \App\Domain\FreeListing\Repository\FreeListingRepository::class);
        $this->app->singleton('blacklist-email-service', \App\Domain\BlacklistEmail\Service\BlacklistEmailService::class);
        $this->app->singleton('blacklist-email-repository', \App\Domain\BlacklistEmail\Repository\BlacklistEmailRepository::class);
        $this->app->singleton('revoic-post-service', \App\Domain\KnowHow\Service\RevoicPostService::class);
        $this->app->singleton('revoic-post-repository', \App\Domain\KnowHow\Repository\RevoicPostRepository::class);
        $this->app->singleton('revoic-post-category-service', \App\Domain\KnowHow\Service\RevoicPostCategoryService::class);
        $this->app->singleton('amazon-credential-service', \App\Domain\Integration\Service\AmazonCredentialService::class);
        $this->app->singleton('amazon-credential-repository', \App\Domain\Integration\Repository\AmazonCredentialRepository::class);
        $this->app->singleton('amazon-marketplace-service', \App\Domain\Integration\Service\AmazonMarketplaceService::class);
        $this->app->singleton('amazon-marketplace-repository', \App\Domain\Integration\Repository\AmazonMarketplaceRepository::class);
        $this->app->singleton('revoic-setting-service', \App\Domain\Setting\Service\RevoicSettingService::class);
        $this->app->singleton('revoic-setting-repository', \App\Domain\Setting\Repository\RevoicSettingRepository::class);

        $this->app->singleton('chat-gpt', \App\Domain\Integration\Service\ChatGPT::class);
        $this->app->singleton('amazon', \App\Domain\Integration\Service\Amazon::class);
        $this->app->bind('amazon-client', \App\Domain\Integration\Client\AmazonClient::class);

        if (config('revoic.fake')) {
            $this->useDemoIntegrations();
        }
    }

    /**
     * Demo mode: prepared OpenAI answers instead of API calls, Amazon SP-API switched off.
     * Instances (not bindings) so openai-php/laravel's deferred provider is never loaded.
     *
     * @return void
     */
    public function useDemoIntegrations()
    {
        $openai = new \App\Domain\Integration\Demo\DemoOpenAIClient();

        $this->app->instance(\OpenAI\Contracts\ClientContract::class, $openai);
        $this->app->instance('openai', $openai);
        \OpenAI\Laravel\Facades\OpenAI::clearResolvedInstance('openai');

        $this->app->bind('amazon-client', \App\Domain\Integration\Demo\DemoAmazonClient::class);
    }
}
