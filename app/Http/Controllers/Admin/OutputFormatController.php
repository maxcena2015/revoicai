<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Job\Facade\OutputFormatRepository;
use App\Domain\Job\Facade\OutputFormatService;
use App\Domain\Job\Model\OutputField;
use App\Domain\Job\Model\OutputFormat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OutputFormatController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/OutputFormats/Index', [
            'outputFormats' => OutputFormatRepository::find($request->all()),
            'jobTypes' => Outputformat::getTypesWithNames(),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'outputFormats' => OutputFormatRepository::find($request->all()),
                'message' => 'Success',
            ], 200);
    }

    /**
     * Create the Output Type creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        return Inertia::render('Admin/OutputFormats/Show', [
            'outputFormat' => new OutputFormat(),
            'outputFieldTypes' => OutputField::getFieldTypesWithNames(),
            'jobTypes' => OutputFormat::getTypesWithNames(),
        ]);
    }

    /**
     * @param \Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        OutputFormatService::create(array_merge($request->all(),
            [
                'team_id' => Auth::user()->current_team_id,
            ]
        ));

        return redirect()->route('admin.output-formats.index')->with('flash.success', __('app/controller/admin.createOutputFormat'));
    }

    /**
     * Show the Output Type creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(OutputFormat $outputFormat)
    {
        return Inertia::render('Admin/OutputFormats/Show', [
            'outputFormat' => $outputFormat->load(['fields']),
            'outputFieldTypes' => OutputField::getFieldTypesWithNames(),
            'jobTypes' => OutputFormat::getTypesWithNames(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OutputFormat $outputFormat)
    {
        OutputFormatService::update($outputFormat, array_merge($request->all(),
            [
                'team_id' => $outputFormat->team_id,
            ]
        ));

        return back()->with('flash.success', __('app/controller/admin.updateOutputFormat'));
    }

    /**
     * Delete the given Output Type.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(OutputFormat $outputFormat)
    {
        OutputFormatService::destroy($outputFormat);

        return back()->with('flash.success', __('app/controller/admin.deleteOutputFormat'));
    }

    // Use if only one active output format is needed
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkActive(Request $request)
    {
        return response()->json(
            [
                'hasActiveOutputFormat' => OutputFormat::active()->where('id', '!=', $request->id ?? 0)->count() > 0,
                'message' => 'Success',
            ], 200);
    }
}
