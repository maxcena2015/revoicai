<?php

namespace App\Core\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Prepare exception for rendering.
     *
     * @return \Throwable
     */
    public function render($request, Throwable $e)
    {
        $response = parent::render($request, $e);

        $errors = [
            '503' => ['title' => __('errors.503.title'), 'message' => __('errors.503.message')],
            '404' => ['title' => __('errors.404.title'), 'message' => __('errors.404.message')],
            '403' => ['title' => __('errors.403.title'), 'message' => __('errors.403.message')],
        ];

        if (! config('app.debug')) {
            $errors = array_merge($errors, ['500' => ['title' => __('errors.500.title'), 'message' => __('errors.500.message')]]);
        }

        if (Auth::user()) {
            $page = $request->is('admin*') && Auth::user()->is_admin
                ? 'Errors/Admin/Index'
                : 'Errors/App/Index';
        } else {
            $page = 'Errors/Index';
        }

        if (isset($errors[$response->status()])) {
            return Inertia::render($page, [
                'status' => $response->status(),
                'title' => $errors[$response->status()]['title'],
                'message' => $errors[$response->status()]['message'],
            ])
                ->toResponse($request)
                ->setStatusCode($response->status());
        } elseif ($response->status() === 419) {
            return back()->with([
                'message' => __('errors.419.message'),
            ]);
        }

        return $response;
    }
}
