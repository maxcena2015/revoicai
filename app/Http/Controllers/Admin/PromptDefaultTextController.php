<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Job\Facade\PromptDefaultTextRepository;
use App\Domain\Job\Facade\PromptDefaultTextService;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\Job\Model\PromptDefaultText;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PromptDefaultTextController extends Controller
{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'promptsDefaultTexts' => PromptDefaultTextRepository::find($request->all()),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(PromptDefaultText $prompt_default_text)
    {
        return Inertia::render('Admin/Prompts/DefaultText/Show', [
            'promptDefaultText' => $prompt_default_text,
            'jobTypes' => Outputformat::getTypesWithNames(),
            'jobOutputLangs' => Job::outputLangs(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PromptDefaultText $prompt_default_text)
    {
        PromptDefaultTextService::update($prompt_default_text, $request->all());

        return back()->with('flash.success', __('app/controller/promptDefaultText.updatePromptDefaultText'));
    }

    /**
     * Create the Prompt Default Text creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        return Inertia::render('Admin/Prompts/DefaultText/Show', [
            'promptDefaultText' => new PromptDefaultText(),
            'jobTypes' => Outputformat::getTypesWithNames(),
            'jobOutputLangs' => Job::outputLangs(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PromptDefaultTextService::create($request->all());

        return redirect()->route('admin.prompts.index')->with('flash.success', __('app/controller/promptDefaultText.createPromptDefaultText'));
    }

    /**
     * Delete the given Prompt Default Text.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(PromptDefaultText $prompt_default_text)
    {
        PromptDefaultTextService::destroy($prompt_default_text);

        return back()->with('flash.success', __('app/controller/promptDefaultText.deletePromptDefaultText'));
    }
}
