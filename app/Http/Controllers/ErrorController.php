<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ErrorController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function admin()
    {
        return Inertia::render('Errors/Admin/Index', [
            'status' => 404,
            'title' => __('errors.404.title'),
            'message' => __('errors.404.message'),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function app()
    {
        return Inertia::render('Errors/App/Index', [
            'status' => 404,
            'title' => __('errors.404.title'),
            'message' => __('errors.404.message'),
        ]);
    }
}
