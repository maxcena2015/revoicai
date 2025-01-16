<?php

namespace App\Http\Controllers\Admin\KnowHow;

use App\Domain\KnowHow\Facade\RevoicPostRepository;
use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\KnowHow\Model\RevoicPostCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KnowledgeController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function indexPosts(Request $request)
    {
        return Inertia::render('Admin/KnowHow/Knowledge/IndexPosts', [
            'posts' => RevoicPostRepository::find(array_merge(
                $request->all(),
                [
                    'type' => RevoicPost::TYPE_KNOWLEDGE,
                    'with' => ['category', 'createdUser'],
                ]
            )),
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filterPosts(Request $request)
    {
        return response()->json(
            [
                'posts' => RevoicPostRepository::find(array_merge(
                    $request->all(),
                    [
                        'type' => RevoicPost::TYPE_KNOWLEDGE,
                        'with' => ['category', 'createdUser'],
                    ]
                )),
                'message' => 'Success',
            ],
            200
        );
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function indexCategories()
    {
        return Inertia::render('Admin/KnowHow/Knowledge/IndexCategories', [
            'categories' => RevoicPostCategory::type(RevoicPost::TYPE_KNOWLEDGE)->get()->sortBy('order')->values(),
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filterCategories(Request $request)
    {
        return response()->json(
            [
                'categories' => RevoicPostRepository::find(array_merge(
                    $request->all(),
                    [
                        'type' => RevoicPost::TYPE_KNOWLEDGE,
                    ]
                )),
                'message' => 'Success',
            ],
            200
        );
    }
}
