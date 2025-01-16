<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Job\Facade\JobRepository;
use App\Domain\Job\Model\Job;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JobController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function deletedIndex(Request $request)
    {
        return Inertia::render('Admin/Jobs/Deleted', [
            'deletedJobs' => JobRepository::find(array_merge($request->all(),
                [
                    'with' => ['user', 'prompt.outputFormat'],
                    'is_deleted' => true,
                ]
            )),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function deletedFilter(Request $request)
    {
        return response()->json(
            [
                'deletedJobs' => JobRepository::find(array_merge($request->all(),
                    [
                        'with' => ['user', 'prompt.outputFormat'],
                        'is_deleted' => true,
                    ]
                )),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function updateIsDeletedJob(Request $request, Job $job)
    {
        return back()->with('flash.error', 'Not implemented!');
    }
}
