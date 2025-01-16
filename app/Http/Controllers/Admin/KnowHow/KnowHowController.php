<?php

namespace App\Http\Controllers\Admin\KnowHow;

use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\KnowHow\Model\RevoicPostCategory;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class KnowHowController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Admin/KnowHow/Index', [
            'tabsPostsData' => RevoicPost::getTabsData(),
            'tabsCategoriesData' => RevoicPostCategory::getTabsData(),
        ]);
    }
}
