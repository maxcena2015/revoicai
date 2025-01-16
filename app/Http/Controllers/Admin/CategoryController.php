<?php

namespace App\Http\Controllers\Admin;

use App\Domain\KnowHow\Facade\RevoicPostCategoryService;
use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\KnowHow\Model\RevoicPostCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function add($type)
    {
        return Inertia::render('Admin/KnowHow/CategoryShow', [
            'category' => new RevoicPostCategory(['type' => $type]),
            'categories' => RevoicPostCategory::type($type)->get()->sortBy('order')->values(),
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
        ]);
    }

    /**
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function show($type, RevoicPostCategory $category)
    {
        return Inertia::render('Admin/KnowHow/CategoryShow', [
            'category' => $category,
            'categories' => RevoicPostCategory::type($type)->get()->sortBy('order')->values(),
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
        ]);
    }

    /**
     * Create the given Category.
     *
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $type)
    {
        RevoicPostCategoryService::create($request->all(), $type);

        return redirect()->route('admin.know-how.'.$type.'.categories.index')->with('flash.success', __('app/controller/category.createCategory'));
    }

    /**
     * Update the given Category.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RevoicPostCategory $category)
    {
        RevoicPostCategoryService::update($request->all(), $category);

        return back()->with('flash.success', __('app/controller/category.updateCategory'));
    }

    /**
     * Delete the given Category.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(RevoicPostCategory $category)
    {
        RevoicPostCategoryService::destroy($category);

        return redirect()->route('admin.know-how.'.$category->type.'.categories.index')->with('flash.success', __('app/controller/category.deleteCategory'));
    }

    /**
     * Update are given Categories.
     *
     * @return \Illuminate\Http\Response
     */
    public function updateOrderCategories(Request $request)
    {
        RevoicPostCategoryService::updateOrderCategories($request->input('items', []));

        return back()->with('flash.success', __('app/controller/category.updateOrderCategories'));
    }
}
