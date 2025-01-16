<?php

namespace App\Http\Controllers\App\Team;

use App\Domain\Job\Facade\OutputBlacklistRepository;
use App\Domain\Job\Facade\OutputBlacklistService;
use App\Domain\Job\Facade\OutputFieldExtendService;
use App\Domain\Job\Model\OutputBlacklist;
use App\Domain\Job\Model\OutputFormat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TeamOutputSettingsController extends Controller
{
    /**
     * Show the team Output settings page.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $team = Auth::user()->team;

        return Inertia::render('App/Team/OutputSettings/Index', [
            'team' => $team,
            'activeOutputFormats' => OutputFormat::active()->with('fields')->get()->append('job_type_name'),
            'teamOutputFieldsExtend' => $team->outputFieldExtends,
            'teamBlacklists' => OutputBlacklistRepository::find(array_merge($request->all(),
                [
                    'team_id' => $team->id,
                ]
            )),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function blacklistsFilter(Request $request)
    {
        return response()->json(
            [
                'teamBlacklists' => OutputBlacklistRepository::find(array_merge($request->all(),
                    [
                        'team_id' => Auth::user()->team->id,
                    ]
                )),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function outputFieldsExtendCreateUpdate(Request $request)
    {
        $team = Auth::user()->team;

        // convert request format
        $team_output_fields = collect($request->input('team_output_fields', []))->map(function ($team_output_field) use ($team) {
            $data = [
                'field_id' => $team_output_field['field_id'] ?? null,
                'team_id' => $team->id,
                'user_id' => Auth::user()->id,
                'active' => $team_output_field['active'] ?? false,
            ];

            foreach ($team_output_field['rules'] ?? [] as $rule) {
                $data[$rule['key']] = $rule['value'];
            }

            return $data;
        });

        // update or create fields
        foreach ($team_output_fields as $team_output_field) {
            OutputFieldExtendService::updateOrCreate($team_output_field);
        }

        return back()->with('flash.success', __('app/controller/teamOutputSettings.updateFieldsExtend'));
    }

    /**
     * Create the Output Blacklist creation screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function blacklistAdd()
    {
        return Inertia::render('App/Team/OutputSettings/Blacklist', [
            'team' => Auth::user()->team,
            'teamBlacklist' => null,
        ]);
    }

    /**
     * Show the Output Blacklist screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function blacklistShow(OutputBlacklist $blacklist)
    {
        $this->authorize('access', $blacklist);

        return Inertia::render('App/Team/OutputSettings/Blacklist', [
            'team' => Auth::user()->team,
            'teamBlacklist' => $blacklist,
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function blacklistUpdate(Request $request, OutputBlacklist $blacklist)
    {
        $this->authorize('access', $blacklist);

        OutputBlacklistService::update($blacklist, $request->all());

        return back()->with('flash.success', __('app/controller/teamOutputSettings.updateBlacklist'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function blacklistStore(Request $request)
    {
        OutputBlacklistService::create(array_merge($request->all(),
            [
                'team_id' => Auth::user()->current_team_id,
                'user_id' => Auth::user()->id,
            ]
        ));

        return redirect()->route('team.output-settings.index')->with('flash.success', __('app/controller/teamOutputSettings.createBlacklist'));
    }

    /**
     * Delete the given Output Blacklist.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function blacklistDestroy(OutputBlacklist $blacklist)
    {
        $this->authorize('access', $blacklist);

        OutputBlacklistService::destroy($blacklist);

        return back()->with('flash.success', __('app/controller/teamOutputSettings.deleteBlacklist'));
    }
}
