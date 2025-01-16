<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Domain\Setting\Facade\RevoicSettingRepository;
use App\Domain\Setting\Facade\RevoicSettingService;
use App\Domain\Setting\Model\RevoicSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GeneralController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/Settings/General/Index', [
            'revoicSettings' => RevoicSettingRepository::find($request->all()),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'revoicSettings' => RevoicSettingRepository::find($request->all()),
                'message' => 'Success',
            ],
            200
        );
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(RevoicSetting $setting)
    {
        return Inertia::render('Admin/Settings/General/Show', [
            'revoicSetting' => $setting,
        ]);
    }

    /**
     * Update Revoic Setting.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RevoicSetting $setting)
    {
        RevoicSettingService::update($setting, $request->all());

        return back()->with('flash.success', __('app/controller/generalController.updateSetting'));
    }

    /**
     * Create the Revoic Setting creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        return Inertia::render('Admin/Settings/General/Show', [
            'revoicSetting' => new RevoicSetting(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        RevoicSettingService::create($request->all());

        return redirect()->route('admin.settings.general.index')->with('flash.success', __('app/controller/generalController.createSetting'));
    }

    /**
     * Delete the given Revoic Settings.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(RevoicSetting $setting)
    {
        RevoicSettingService::destroy($setting);

        return back()->with('flash.success', __('app/controller/generalController.deleteSetting'));
    }
}
