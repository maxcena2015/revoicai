<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Job\Facade\OutputFieldService;
use App\Domain\Job\Model\OutputField;
use App\Domain\Job\Model\OutputFormat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OutputFieldController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        OutputFieldService::create($request->all());

        return redirect()->route('admin.output-formats.show', $request->output_format_id)->with('flash.success', __('app/controller/admin.createOutputField'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OutputField $output_field)
    {
        OutputFieldService::update($output_field, $request->all());

        return back()->with('flash.success', __('app/controller/admin.updateOutputField'));
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrder(Request $request, OutputFormat $outputFormat)
    {
        OutputFieldService::updateFieldsOrder($request->all());

        return response()->json(
            [
                'fields' => $outputFormat->fields,
                'message' => 'Success',
            ], 200);
    }

    /**
     * Delete the given Output Field.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(OutputField $output_field)
    {
        OutputFieldService::destroy($output_field);

        return back()->with('flash.success', __('app/controller/admin.deleteOutputField'));
    }
}
