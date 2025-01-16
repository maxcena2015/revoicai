<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Laravel\Jetstream\Jetstream;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
 | -----------------------------------------------------------------------
 | Public area
 | -----------------------------------------------------------------------
 */
Route::namespace('App\Http\Controllers')->group(function () {
    Route::get('/', 'IndexController@index')->name('index');
    Route::any('app-logout', 'Auth\AuthenticatedSessionController@destroy')->name('logout');

    // only guest group
    Route::middleware(['guest'])->group(function () {
        Route::get('register', 'Auth\RegisteredUserController@create')->name('register');
        Route::post('register', 'Auth\RegisteredUserController@store');
        Route::get('login', 'Auth\AuthenticatedSessionController@create')->name('login');
        Route::post('login', 'Auth\AuthenticatedSessionController@store');
        Route::get('forgot-password', 'Auth\PasswordResetLinkController@create')->name('password.request');
        Route::post('forgot-password', 'Auth\PasswordResetLinkController@store')->name('password.email');
        Route::get('reset-password/{token}', 'Auth\NewPasswordController@create')->name('password.reset');
        Route::post('reset-password', 'Auth\NewPasswordController@store')->name('password.update');

        //language
        Route::get('lang/{locale}', 'LanguageController@update')->name('lang.update');

        // Create Free Listing
        Route::post('free-listing', 'FreeListingController@store')->name('free-listing.store');
    });

    // not verified users
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('email/verify', 'Auth\VerifyEmailController@show')->name('verification.notice');
        Route::post('email/verification-notification', 'Auth\VerifyEmailController@sendLink')->middleware(['throttle:6,1'])->name('verification.send');
        Route::get('email/verify/{id}/{hash}', 'Auth\VerifyEmailController@verify')->middleware(['signed'])->name('verification.verify');
    });
});

/*
 | -----------------------------------------------------------------------
 | App area
 | -----------------------------------------------------------------------
 */
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->namespace('App\Http\Controllers')->group(function () {

    // User & Profile
    Route::namespace('App\User')->group(function () {
        Route::get('/user/profile', 'UserController@show')->name('profile.show');
        Route::put('password-updated', 'UserController@updatePassword')->name('user-password.update');
        Route::get('/user/profile/lang/{lang}', 'UserController@updateLanguage')->withoutMiddleware('verified')->name('profile.language.update');
    });

    if (Jetstream::hasTeamFeatures()) {
        // Team
        Route::prefix('team')->name('team.')->namespace('App\Team')->group(function () {

            Route::get('/create', 'TeamController@create')->name('create');
            Route::post('/store', 'TeamController@store')->name('store');
            Route::get('/show', 'TeamController@show')->name('show');
            Route::put('/update', 'TeamController@update')->name('update');
            Route::delete('/destroy', 'TeamController@destroy')->name('destroy');

            // Team Credits
            Route::get('/credits', 'TeamController@credits')->name('credits');

            // Team Output Fields Extend
            Route::get('/output-settings', 'TeamOutputSettingsController@index')->name('output-settings.index');
            Route::put('/output-settings/fields-extend', 'TeamOutputSettingsController@outputFieldsExtendCreateUpdate')->name('output-fields-extend.create-update');

            // Team Blacklists
            Route::get('/blacklists/filter', 'TeamOutputSettingsController@blacklistsFilter')->name('output-settings.blacklists.filter');
            Route::get('/blacklist/add', 'TeamOutputSettingsController@blacklistAdd')->name('blacklist.add');
            Route::get('/blacklist/{blacklist}', 'TeamOutputSettingsController@blacklistShow')->name('blacklist.show');
            Route::put('/blacklist/{blacklist}', 'TeamOutputSettingsController@blacklistUpdate')->name('blacklist.update');
            Route::post('/blacklist', 'TeamOutputSettingsController@blacklistStore')->name('blacklist.store');
            Route::delete('/blacklist/{blacklist}', 'TeamOutputSettingsController@blacklistDestroy')->name('blacklist.destroy');

            // Authorize Amazon
            Route::prefix('/amazon')->name('amazon.')->group(function () {
                Route::post('/connect', 'TeamAmazonController@connect')->name('connect');
                Route::put('/reconnect/{credential}', 'TeamAmazonController@reconnect')->name('reconnect');
            });
        });

        // Teams
        Route::prefix('teams')->name('teams.')->namespace('App\Team')->group(function () {
            // Team Members
            Route::post('/{team}/members', 'TeamMemberController@store')->name('members.store');
            Route::delete('/{team}/members/{user}', 'TeamMemberController@destroy')->name('members.destroy');
            Route::put('/{team}/members/{user}', 'TeamMemberController@updateRole')->name('members.update');
        });

        // switch Current Team
        Route::put('/current-team', 'App\Team\TeamController@updateCurrentTeam')->name('current-team.update');
    }

    // Team Invitation
    Route::get('team-invitations/{invitation}', 'App\Team\TeamInvitationController@accept')->middleware(['signed'])->name('team-invitations.accept');
    Route::delete('team-invitations/{invitation}', 'App\Team\TeamInvitationController@destroy')->name('team.invitations.destroy');

    // Jobs
    Route::prefix('/jobs')->name('jobs.')->namespace('App')->group(function () {
        Route::get('/', 'JobController@index')->name('index');
        Route::get('/filter', 'JobController@filter')->name('filter');
        Route::get('/job/{job}/show', 'JobController@show')->name('job.show');
        Route::put('/job/{job}', 'JobController@update')->name('job.update');
        Route::get('/job/add', 'JobController@addSingle')->name('job.addSingle');
        Route::post('/job', 'JobController@store')->name('job.store');
        Route::get('/job/from-file', 'JobController@addFromFile')->name('job.from-file');
        Route::post('/job/file', 'JobController@uploadExcel')->name('job.file-upload');
        Route::delete('/job/{job}', 'JobController@destroy')->name('job.destroy');
        Route::get('/job/{job}/cancel', 'JobController@cancel')->name('job.cancel');
        Route::get('/job/{job}/download-imported-file', 'JobController@downloadImportedExcelFile')->name('job.download-imported-file');
        Route::get('/job/{job}/latest-data', 'JobController@latestData')->name('job.latest-data');
        Route::delete('/job/{job}', 'JobController@destroy')->name('job.destroy');
        Route::delete('/job/{job}/soft-delete', 'JobController@softDelete')->name('job.soft-delete');

    });

    // Prompts
    Route::prefix('/prompts')->name('prompts.')->namespace('App')->group(function () {
        Route::get('/', 'PromptController@index')->name('index');
        Route::get('/filter', 'PromptController@filter')->name('filter');
        Route::get('/prompt/{prompt}/show', 'PromptController@show')->name('show');
        Route::get('/prompt/{prompt}/clone', 'PromptController@clone')->name('clone');
        Route::get('/prompt/add', 'PromptController@add')->name('add');
        Route::put('/prompt/{prompt}', 'PromptController@update')->name('update');
        Route::post('/prompt', 'PromptController@store')->name('store');
        Route::delete('/prompt/{prompt}', 'PromptController@destroy')->name('destroy');
    });

    // Listings
    Route::prefix('/listings')->name('listings.')->namespace('App')->group(function () {
        Route::get('/', 'JobListingController@index')->name('index');

        Route::prefix('/output-format')->name('output-format.')->group(function () {
            Route::get('/{output_format}', 'JobListingController@listings')->name('index');
            Route::get('/{output_format}/filter', 'JobListingController@filter')->name('filter');
        });

        Route::get('/listing/{job_listing}/show', 'JobListingController@show')->name('listing.show');
        Route::put('/{job_listing}/field-data', 'JobListingController@updateFieldData')->name('listing.update-field-data');
        Route::put('/{job_listing}/redo-field-data', 'JobListingController@redoFieldData')->name('listing.redo-field-data');
        Route::put('/{job_listing}/status', 'JobListingController@updateStatus')->name('listing.update-status');
        Route::put('/{job_listing}/assigned-to-user', 'JobListingController@updateAssignedUser')->name('listing.assigned-to-user');

        //Actions
        Route::prefix('/action')->name('action.')->group(function () {
            Route::put('/assignment', 'JobListingController@assignmentAction')->name('assignment');
            Route::put('/transfer', 'JobListingController@transferAction')->name('transfer');
            Route::get('/download', 'JobListingController@downloadSelected')->name('download');
            Route::delete('/destroy-ids', 'JobListingController@destroyListings')->name('destroy-ids');
        });
    });

    // Billing
    Route::prefix('/billing')->name('billing.')->namespace('App')->group(function () {
        Route::get('/', 'BillingController@index')->name('index');
    });

    //Know-how
    Route::prefix('/know-how')->name('know-how.')->namespace('App')->group(function () {
        Route::get('/{type}', 'KnowHowController@index')->name('index');
        Route::get('/{type}/category/{category}', 'KnowHowController@category')->name('category.index');
        Route::get('/{type}/post/{post}', 'KnowHowController@post')->name('post.index');
    });

    // Amazon Selling-Pertner API
    Route::prefix('/sp-amazon')->name('sp-amazon.')->namespace('App')->group(function () {
        Route::get('/auth-start-callback', 'AmazonController@authStartCallback')->name('auth-start-callback');
    });
    //sp-amazon/auth-start-callback
    Route::any('{page}', 'ErrorController@app')->where('page', '^(?!admin).*$');
});

/*
 | -----------------------------------------------------------------------
 | Admin area
 | -----------------------------------------------------------------------
 */

Route::prefix('/admin')->namespace('App\Http\Controllers\Admin')->middleware(['auth:sanctum', 'admin'])->name('admin.')->group(function () {
    Route::get('/', 'IndexController@index')->name('index');

    // Users
    Route::get('/users', 'UserController@index')->name('users.index');
    Route::get('/users/filter', 'UserController@filter')->name('users.filter');
    Route::get('/users/{userId}/show', 'UserController@show')->name('users.show');
    Route::put('/users/{userId}/update', 'UserController@update')->name('users.update');
    Route::put('/users/{userId}/update-admin', 'UserController@updateIsAdmin')->name('users.update-admin');
    Route::get('/users/create', 'UserController@create')->name('users.create');
    Route::post('/users', 'UserController@store')->name('users.store');

    // User Impersonate mode
    Route::get('user/{id}/impersonate', 'UserController@impersonate')->name('users.impersonate');
    Route::get('impersonate-leave', 'UserController@impersonateLeave')->withoutMiddleware(['admin'])->name('impersonate-leave');

    // Deleted Jobs
    Route::get('/jobs/deleted', 'JobController@deletedIndex')->name('jobs.deleted.index');
    Route::get('/jobs/deleted/filter', 'JobController@deletedFilter')->name('jobs.deleted.filter');

    // Team credits
    Route::get('/team-credits', 'TeamCreditController@index')->name('team-credits.index');
    Route::get('/team-credits/filter', 'TeamCreditController@filter')->name('team-credits.filter');
    Route::get('/team-credits/{team}/show', 'TeamCreditController@show')->name('team-credits.show');
    Route::get('/team-credits/show-filter', 'TeamCreditController@showFilter')->name('team-credits.show.filter');
    Route::post('/team-credits/add', 'TeamCreditController@add')->name('team-credits.add');
    Route::post('/team-credits/switch-credit-plan', 'TeamCreditController@switchCreditPlan')->name('team-credits.switch-credit-plan');

    // Prompts
    Route::get('/prompts', 'PromptController@index')->name('prompts.index');
    Route::get('/prompts/filter', 'PromptController@filter')->name('prompts.filter');
    Route::get('/prompts/{prompt}/show', 'PromptController@show')->name('prompts.show');
    Route::get('/prompts/{prompt}/clone', 'PromptController@clone')->name('prompts.clone');
    Route::get('/prompts/add', 'PromptController@add')->name('prompts.add');
    Route::put('/prompts/{prompt}', 'PromptController@update')->name('prompts.update');
    Route::post('/prompts', 'PromptController@store')->name('prompts.store');
    Route::put('/prompts/{prompt}/switch-is-active', 'PromptController@updateIsActive')->name('prompts.switch-is-active');
    Route::delete('/prompts/{prompt}', 'PromptController@destroy')->name('prompts.destroy');

    // Prompts Default Text
    Route::get('/prompts/default-text/filter', 'PromptDefaultTextController@filter')->name('prompts.default-text.filter');
    Route::get('/prompts/default-text/{prompt_default_text}/show', 'PromptDefaultTextController@show')->name('prompts.default-text.show');
    Route::get('/prompts/default-text/add', 'PromptDefaultTextController@add')->name('prompts.default-text.add');
    Route::put('/prompts/default-text/{prompt_default_text}', 'PromptDefaultTextController@update')->name('prompts.default-text.update');
    Route::post('/prompts/default-text', 'PromptDefaultTextController@store')->name('prompts.default-text.store');
    Route::delete('/prompts/default-text/{prompt_default_text}', 'PromptDefaultTextController@destroy')->name('prompts.default-text.destroy');

    // Output formats
    Route::get('/output-formats', 'OutputFormatController@index')->name('output-formats.index');
    Route::get('/output-formats/filter', 'OutputFormatController@filter')->name('output-formats.filter');
    // Use if only one active output format is needed
    Route::get('/output-formats/add', 'OutputFormatController@add')->name('output-formats.add');
    Route::post('/output-formats', 'OutputFormatController@store')->name('output-formats.store');
    Route::get('/output-formats/{output_format}/show', 'OutputFormatController@show')->name('output-formats.show');
    Route::put('/output-formats/{output_format}/update', 'OutputFormatController@update')->name('output-formats.update');
    Route::delete('/output-formats/{output_format}', 'OutputFormatController@destroy')->name('output-formats.destroy');

    // Output Fields
    Route::post('/output-field', 'OutputFieldController@store')->name('output-field.store');
    Route::put('/output-field/{output_field}/update', 'OutputFieldController@update')->name('output-field.update');
    Route::post('/{output_format}/fields/update-order', 'OutputFieldController@updateOrder')->name('fields.update-order');
    Route::delete('/output-field/{output_field}', 'OutputFieldController@destroy')->name('output-field.destroy');

    // Free Listings
    Route::get('/free-listings', 'FreeListingController@index')->name('free-listings.index');
    Route::get('/free-listings/filter', 'FreeListingController@filter')->name('free-listings.filter');
    Route::get('/free-listings/{free_listing}/show', 'FreeListingController@show')->name('free-listings.show');
    Route::get('/free-listings/{email}/filter', 'FreeListingController@showFilter')->name('free-listings.show-filter');

    // Email Blacklist
    Route::get('/blacklist-emails', 'BlacklistEmailController@index')->name('blacklist-emails.index');
    Route::get('/blacklist-emails/filter', 'BlacklistEmailController@filter')->name('blacklist-emails.filter');
    Route::put('/blacklist-emails/{email}/to-blacklist', 'BlacklistEmailController@create')->name('blacklist-email.to-blacklist');
    Route::delete('/blacklist-emails/{email}', 'BlacklistEmailController@delete')->name('blacklist-email.remove-from-blacklist');

    // Free Listings
    Route::get('/free-listings', 'FreeListingController@index')->name('free-listings.index');
    Route::get('/free-listings/filter', 'FreeListingController@filter')->name('free-listings.filter');
    Route::get('/free-listings/{free_listing}/show', 'FreeListingController@show')->name('free-listings.show');
    Route::get('/free-listings/{email}/filter', 'FreeListingController@showFilter')->name('free-listings.show-filter');

    // ChatGPT
    Route::get('/chat-gpt', 'ChatGPTController@index')->name('chat-gpt');
    Route::get('/chat-gpt/run', 'ChatGPTController@run')->name('chat-gpt.run');

    //Know-how
    Route::name('know-how.')->namespace('KnowHow')->group(function () {
        Route::get('/know-how', 'KnowHowController@index')->name('index');

        // Blog
        Route::prefix('/blog')->name('blog.')->group(function () {
            //Posts
            Route::get('/posts', 'BlogController@indexPosts')->name('posts.index');
            Route::get('/posts/filter', 'BlogController@filterPosts')->name('posts.filter');

            // Blog Categories
            Route::get('/categories', 'BlogController@indexCategories')->name('categories.index');
            Route::get('/categories/filter', 'BlogController@filterCategories')->name('categories.filter');
        });

        // Knowledge
        Route::prefix('/knowledge')->name('knowledge.')->group(function () {
            // Posts
            Route::get('/posts', 'KnowledgeController@indexPosts')->name('posts.index');
            Route::get('/posts/filter', 'KnowledgeController@filterPosts')->name('posts.filter');

            // Categories
            Route::get('/categories', 'KnowledgeController@indexCategories')->name('categories.index');
            Route::get('/categories/filter', 'KnowledgeController@filterCategories')->name('categories.filter');
        });
    });

    // Posts
    Route::get('/posts/{type}/add', 'PostController@add')->name('post.add');
    Route::post('/posts/{type}', 'PostController@store')->name('post.store');
    Route::put('/posts/{post}/update', 'PostController@update')->name('post.update');
    Route::get('/posts/{type}/{post}/show', 'PostController@show')->name('post.show');
    Route::delete('/posts/{post}', 'PostController@destroy')->name('post.destroy');

    // Categories
    Route::get('/categories/{type}/add', 'CategoryController@add')->name('category.add');
    Route::post('/categories/{type}', 'CategoryController@store')->name('category.store');
    Route::put('/categories/{category}/update', 'CategoryController@update')->name('category.update');
    Route::put('/categories/order-categories', 'CategoryController@updateOrderCategories')->name('order-categories.update');
    Route::get('/categories/{type}/{category}/show', 'CategoryController@show')->name('category.show');
    Route::delete('/categories/{category}', 'CategoryController@destroy')->name('category.destroy');

    // Settings
    Route::prefix('/settings')->name('settings.')->namespace('Settings')->group(function () {
        // General
        Route::get('/general', 'GeneralController@index')->name('general.index');
        Route::get('/general/filter', 'GeneralController@filter')->name('general.filter');
        Route::get('/general/setting/add', 'GeneralController@add')->name('general.setting.add');
        Route::post('/general/setting', 'GeneralController@store')->name('general.setting.store');
        Route::get('/general/setting/{setting}/show', 'GeneralController@show')->name('general.setting.show');
        Route::put('/general/setting/{setting}', 'GeneralController@update')->name('general.setting.update');
        Route::delete('/general/setting/{setting}', 'GeneralController@destroy')->name('general.setting.destroy');

        //Amazon Marketplaces
        Route::get('/amazon-marketplaces', 'AmazonMarketplaceController@index')->name('amazon-marketplaces.index');
        Route::get('/amazon-marketplaces/filter', 'AmazonMarketplaceController@filter')->name('amazon-marketplaces.filter');
        Route::get('/amazon-marketplace/add', 'AmazonMarketplaceController@add')->name('amazon-marketplace.add');
        Route::post('/amazon-marketplace', 'AmazonMarketplaceController@store')->name('amazon-marketplace.store');
        Route::get('/amazon-marketplaces/{marketplace}/show', 'AmazonMarketplaceController@show')->name('amazon-marketplace.show');
        Route::put('/amazon-marketplaces/{marketplace}/update', 'AmazonMarketplaceController@update')->name('amazon-marketplace.update');
        Route::delete('/amazon-marketplace/{marketplace}', 'AmazonMarketplaceController@destroy')->name('amazon-marketplace.destroy');
    });

    Route::any('{page}', '\App\Http\Controllers\ErrorController@admin')->where('page', '(.*)');
});
