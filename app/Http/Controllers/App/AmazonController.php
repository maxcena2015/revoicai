<?php

namespace App\Http\Controllers\App;

use App\Domain\Integration\Facade\Amazon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AmazonController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function authStartCallback(Request $request)
    {
        return Amazon::authStartCallback(array_merge($request->all(), ['referer_url' => $request->headers->get('referer')]))
            ? redirect()->route('team.show')->with('flash.success', __('app/controller/amazonController.startAuthorizationSuccess'))
            : redirect()->route('team.show')->with('flash.error', __('app/controller/amazonController.startAuthorizationError'));
    }
}
