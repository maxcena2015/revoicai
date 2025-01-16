<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Domain\Integration\Facade\AmazonMarketplaceRepository;
use App\Domain\Integration\Facade\AmazonMarketplaceService;
use App\Domain\Integration\Model\AmazonMarketplace;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AmazonMarketplaceController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/Settings/AmazonMarketplaces/Index', [
            'marketplaces' => AmazonMarketplaceRepository::find($request->all()),
            'regionsNames' => AmazonMarketplace::getRegionsWithNames(),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'marketplaces' => AmazonMarketplaceRepository::find($request->all()),
                'message' => 'Success',
            ], 200);
    }

    /**
     * Add the Amazon marketplace marketplace screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        return Inertia::render('Admin/Settings/AmazonMarketplaces/Show', [
            'marketplace' => null,
            'regionsNames' => AmazonMarketplace::getRegionsWithNames(),
        ]);
    }

    /**
     * Show the Amazon marketplace screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(AmazonMarketplace $marketplace)
    {
        return Inertia::render('Admin/Settings/AmazonMarketplaces/Show', [
            'marketplace' => $marketplace,
            'regionsNames' => AmazonMarketplace::getRegionsWithNames(),
        ]);
    }

    /**
     * Update the given Amazon marketplace.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AmazonMarketplace $marketplace)
    {
        AmazonMarketplaceService::update($marketplace, $request->all());

        return back()->with('flash.success', __('app/controller/amazonMarketplaces.updateAmazonMarketplace'));
    }

    /**
     * Create Amazon marketplace.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        AmazonMarketplaceService::create($request->all());

        return redirect()->route('admin.settings.amazon-marketplaces.index')->with('flash.success', __('app/controller/amazonMarketplaces.createAmazonMarketplace'));
    }

    /**
     * Delete the given Amazon marketplace.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(AmazonMarketplace $marketplace)
    {
        AmazonMarketplaceService::destroy($marketplace);

        return back()->with('flash.success', __('app/controller/amazonMarketplaces.deleteAmazonMarketplace'));
    }
}
