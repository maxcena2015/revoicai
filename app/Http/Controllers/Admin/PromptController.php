<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Job\Facade\PromptDefaultTextRepository;
use App\Domain\Job\Facade\PromptRepository;
use App\Domain\Job\Facade\PromptService;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\Job\Model\Prompt;
use App\Domain\Job\Model\PromptDefaultText;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PromptController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/Prompts/Index',
            [
                'prompts' => PromptRepository::find(array_merge($request->all(),
                    [
                        'with' => ['user', 'outputFormat'],
                        'is_system' => true,
                    ]
                )),
                'promptsDefaultTexts' => PromptDefaultTextRepository::find($request->all()),
                'jobTypesName' => OutputFormat::getActiveTypesWithNames(),
                'jobOutputLangs' => Job::outputLangs(),
            ]
        );
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'prompts' => PromptRepository::find(array_merge($request->all(),
                    [
                        'with' => ['user', 'outputFormat'],
                        'is_system' => true,
                    ]
                )),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(Prompt $prompt)
    {
        return Inertia::render('Admin/Prompts/Show', [
            'prompt' => $prompt,
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'promptsDefaultTexts' => PromptDefaultText::all(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Prompt $prompt)
    {
        PromptService::update($prompt, $request->all());

        return back()->with('flash.success', __('app/controller/prompt.updatePrompt'));
    }

    /**
     * Clone the Prompt creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function clone(Prompt $prompt)
    {
        $prompt->id = null;
        $prompt->team_id = Auth::user()->current_team_id;
        $prompt->name = __('app/controller/prompt.copy').' '.$prompt->name;

        return Inertia::render('Admin/Prompts/Show', [
            'prompt' => $prompt,
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'promptsDefaultTexts' => PromptDefaultText::all(),
        ]);
    }

    /**
     * Create the System Prompt creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        return Inertia::render('Admin/Prompts/Show', [
            'prompt' => new Prompt(),
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'promptsDefaultTexts' => PromptDefaultText::all(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PromptService::create(array_merge($request->all(),
            [
                'team_id' => Auth::user()->current_team_id,
                'user_id' => Auth::user()->id,
                'is_system' => true,
            ]
        ));

        return redirect()->route('admin.prompts.index')->with('flash.success', __('app/controller/prompt.createSystemPrompt'));
    }

    /**
     * Update is_active field to Prompt.
     *
     * @return \Illuminate\Http\Response
     */
    public function updateIsActive(Request $request, Prompt $prompt)
    {
        PromptService::updateIsActive($prompt, $request->all());

        return back()->with('flash.success', __('app/controller/prompt.fieldIsActiveUpdate'));
    }

    /**
     * Delete the given Prompt.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Prompt $prompt)
    {
        PromptService::destroy($prompt);

        return back()->with('flash.success', __('app/controller/prompt.deletePrompt'));
    }
}
