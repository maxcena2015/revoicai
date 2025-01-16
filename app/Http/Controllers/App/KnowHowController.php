<?php

namespace App\Http\Controllers\App;

use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\KnowHow\Model\RevoicPostCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KnowHowController extends Controller
{
    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $type)
    {
        $category = RevoicPostCategory::type($type)->where('parent_id', null)->orderBy('order', 'asc')->first();

        return Inertia::render('App/KnowHow/'.ucfirst($type).'/Index', [
            'type' => $type,
            'category' => $category,
            'categories' => RevoicPostCategory::type($type)->orderBy('order', 'asc')->get(),
            'posts' => $category?->posts()->published($type)->get() ?? [],
        ]);
    }

    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function category(Request $request, $type, RevoicPostCategory $category)
    {
        return Inertia::render('App/KnowHow/'.ucfirst($type).'/Index', [
            'type' => $type,
            'category' => $category,
            'categories' => RevoicPostCategory::type($type)->orderBy('order', 'asc')->get(),
            'posts' => $category?->posts()->published($type)->get() ?? [],
        ]);
    }

    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function post(Request $request, $type, RevoicPost $post)
    {
        return Inertia::render('App/KnowHow/'.ucfirst($type).'/Post', [
            'post' => $post->load(['category', 'createdUser']),
            'categories' => RevoicPostCategory::type($type)->orderBy('order', 'asc')->get(),
        ]);
    }
}
