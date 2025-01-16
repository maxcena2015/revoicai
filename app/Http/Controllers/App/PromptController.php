<?php

namespace App\Http\Controllers\App;

use App\Domain\Job\Facade\PromptRepository;
use App\Domain\Job\Facade\PromptService;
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
        return Inertia::render('App/Prompts/Index', [
            'prompts' => PromptRepository::find(array_merge($request->all(),
                [
                    'with' => ['outputFormat'],
                    'team_id' => Auth::user()->current_team_id,
                ]
            )),
            'jobTypesName' => OutputFormat::getActiveTypesWithNames(),
        ]);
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
                        'with' => ['outputFormat'],
                        'team_id' => Auth::user()->current_team_id,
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
        $this->authorize('view', $prompt);

        return Inertia::render('App/Prompts/Show', [
            'prompt' => $prompt,
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'promptsDefaultTexts' => PromptDefaultText::all(),
            'canEditPrompt' => Auth::user()->can('write', $prompt),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Prompt $prompt)
    {
        $this->authorize('write', $prompt);

        $prompt = PromptService::update($prompt, $request->all());

        return back()->with('flash.success', __('app/controller/prompt.updatePrompt'));
    }

    /**
     * Create the Prompt creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        return Inertia::render('App/Prompts/Show', [
            'prompt' => new Prompt(),
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'promptsDefaultTexts' => PromptDefaultText::all(),
        ]);
    }

    /**
     * @param \Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PromptService::create(array_merge($request->all(),
            [
                'team_id' => Auth::user()->current_team_id,
                'user_id' => Auth::user()->id,
                'is_system' => false,
                'is_active' => true,
            ]
        ));

        return redirect()->route('prompts.index')->with('flash.success', __('app/controller/prompt.createPrompt'));
    }

    /**
     * Clone the Prompt creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function clone(Prompt $prompt)
    {
        $clonedPrompt = new Prompt(array_merge($prompt->toArray(), [
            'id' => null,
            'is_system' => false,
            'team_id' => Auth::user()->current_team_id,
            'name' => __('app/controller/prompt.copy').' '.$prompt->name,
        ]));

        return Inertia::render('App/Prompts/Show', [
            'prompt' => $clonedPrompt,
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'promptsDefaultTexts' => PromptDefaultText::all(),
        ]);
    }

    /**
     * Delete the given Prompt.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Prompt $prompt)
    {
        $this->authorize('delete', $prompt);

        PromptService::destroy($prompt);

        return back()->with('flash.success', __('app/controller/prompt.deletePrompt'));
    }
}
