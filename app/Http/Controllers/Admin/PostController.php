<?php

namespace App\Http\Controllers\Admin;

use App\Domain\KnowHow\Facade\RevoicPostService;
use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\KnowHow\Model\RevoicPostCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function add($type)
    {
        return Inertia::render('Admin/KnowHow/PostShow', [
            'post' => new RevoicPost(['type' => $type]),
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
            'postCategories' => RevoicPostCategory::type($type)->get()->sortBy('order')->values(),
        ]);
    }

    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function show($type, RevoicPost $post)
    {
        return Inertia::render('Admin/KnowHow/PostShow', [
            'post' => $post,
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
            'postCategories' => RevoicPostCategory::type($type)->get()->sortBy('order')->values(),
        ]);
    }

    /**
     * Create the given Post.
     *
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $type)
    {
        RevoicPostService::create($request->all(), $type);

        return redirect()->route('admin.know-how.'.$type.'.posts.index')->with('flash.success', __('app/controller/post.createPost'));
    }

    /**
     * Update the given Post.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RevoicPost $post)
    {
        RevoicPostService::update($request->all(), $post);

        return back()->with('flash.success', __('app/controller/post.updatePost'));
    }

    /**
     * Delete the given Post.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(RevoicPost $post)
    {
        RevoicPostService::destroy($post);

        return redirect()->route('admin.know-how.'.$post->type.'.posts.index')->with('flash.success', __('app/controller/post.deletePost'));
    }
}
