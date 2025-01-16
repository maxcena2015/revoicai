<?php

namespace App\Http\Controllers\App;

use App\Domain\Job\Facade\ExcelImportService;
use App\Domain\Job\Facade\JobRepository;
use App\Domain\Job\Facade\JobService;
use App\Domain\Job\Facade\PromptRepository;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\KnowHow\Model\RevoicPost;
use App\Domain\Setting\Model\RevoicSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class JobController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('App/Jobs/Index', [
            'jobs' => JobRepository::find(array_merge($request->all(),
                [
                    'with' => ['user', 'prompt.outputFormat'],
                    'team_id' => Auth::user()->current_team_id,
                ]
            )),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'jobs' => JobRepository::find(array_merge($request->all(),
                    [
                        'with' => ['user', 'prompt.outputFormat'],
                        'team_id' => Auth::user()->current_team_id,
                    ]
                )),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadExcel(Request $request)
    {
        return response()->json(
            [
                'upload' => ExcelImportService::uploadExcel($request->file('uploadExcel')),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(Job $job)
    {
        $this->authorize('access', $job);

        if ($job->status == Job::STATUS_DRAFT) {
            return Inertia::render($job->file_name ? 'App/Jobs/ShowFromFile' : 'App/Jobs/ShowSingle',
                [
                    'job' => $job->load(['items', 'prompt.outputFormat.fields']),
                    'jobOutputLangs' => Job::outputLangs(),
                    'teamBlacklists' => Auth::user()->team->outputBlacklists,
                    'jobTypes' => Outputformat::getTypesWithNames(),
                ]
            );
        } elseif (in_array($job->status, array_keys(Job::$job_statuses))) {
            return Inertia::render('App/Jobs/Show',
                [
                    'job' => $job->load(['items', 'prompt.outputFormat.fields']),
                    'jobOutputLangs' => Job::outputLangs(),
                    'teamBlacklists' => Auth::user()->team->outputBlacklists,
                    'jobTypes' => Outputformat::getTypesWithNames(),
                ]
            );
        } else {
            return redirect()->route('jobs.index')->with('flash.error', __('app/controller/job.undefinedStatus'));
        }

        return redirect()->route('jobs.index');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Job $job)
    {
        $this->authorize('access', $job);

        JobService::update($job, $request->all());

        return redirect()->route('jobs.index')->with('flash.success', __('app/controller/job.jobUpdated'));
    }

    /**
     * Create the Job creation screen.
     *
     * @return \Inertia\Response
     */
    public function addSingle()
    {
        return Inertia::render('App/Jobs/AddSingle', [
            'prompts' => PromptRepository::find(
                [
                    'with' => ['outputFormat.fields'],
                    'types' => OutputFormat::getActiveTypes(),
                    'team_id' => Auth::user()->current_team_id,
                ]
            )->data,
            'jobOutputLangs' => Job::outputLangs(),
            'teamBlacklists' => Auth::user()->team->outputBlacklists,
            'jobTypes' => Outputformat::getTypesWithNames(),
        ]);
    }

    /**
     * Create the Job from file.
     *
     * @return \Inertia\Response
     */
    public function addFromFile()
    {
        return Inertia::render('App/Jobs/AddFromFile', [
            'prompts' => PromptRepository::find(
                [
                    'with' => ['outputFormat.fields'],
                    'types' => OutputFormat::getActiveTypes(),
                    'team_id' => Auth::user()->current_team_id,
                ]
            )->data,
            'jobOutputLangs' => Job::outputLangs(),
            'teamBlacklists' => Auth::user()->team->outputBlacklists,
            'jobTypes' => Outputformat::getTypesWithNames(),
            'helpLinkToPost' => RevoicPost::find(RevoicSetting::where('key', 'help_links.job.post_id.copy_header')->first()?->value ?? null),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        JobService::create(array_merge($request->all(), [
            'user_id' => Auth::user()->id,
            'team_id' => $request->user()->current_team_id,
        ]));

        return redirect()->route('jobs.index')->with('flash.success', __('app/controller/job.jobCreated'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function cancel(Job $job)
    {
        $this->authorize('access', $job);

        JobService::cancel($job);

        return redirect()->route('jobs.index')->with('flash.error', __('app/controller/job.jobCancelled'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function downloadImportedExcelFile(Job $job)
    {
        $this->authorize('access', $job);

        return ExcelImportService::downloadImportedExcelFile($job);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function latestData(Request $request, Job $job)
    {
        $this->authorize('access', $job);

        return response()->json(
            [
                'job' => $job,
                'message' => 'Success',
            ], 200);
    }

    /**
     * Delete the given Job.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Job $job)
    {
        $this->authorize('access', $job);

        JobService::destroy($job);

        return redirect()->route('jobs.index')->with('flash.success', __('app/controller/job.deleteJob'));
    }

    /**
     * Soft Delete (change field is_deleted=true ) the given Job.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function softDelete(Job $job)
    {
        $this->authorize('access', $job);

        JobService::softDeleteNotValidate($job);

        return redirect()->route('jobs.index')->with('flash.success', __('app/controller/job.softDeleteJob'));
    }
}
