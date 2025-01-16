<?php

namespace App\Http\Controllers\App;

use App\Domain\Integration\Exception\AmazonException;
use App\Domain\Integration\Model\AmazonMarketplace;
use App\Domain\Job\Export\ListingsExport;
use App\Domain\Job\Facade\JobListingRepository;
use App\Domain\Job\Facade\JobListingService;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\JobListing;
use App\Domain\Job\Model\OutputFormat;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ListingAssignmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class JobListingController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('App/Listings/Index', [
            'listingsGroupByOutputFormat' => JobListing::groupByOutputFormat(Auth::user()->current_team_id),
            'jobTypesNames' => Outputformat::getTypesWithNames(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function listings(Request $request, OutputFormat $outputFormat)
    {
        $data_filters = $request->has('job') ? ['filters' => ['job_id' => $request->job]] : [];

        $jobListings = JobListingRepository::find(array_merge($request->all(), $data_filters,
            [
                'with' => ['job.prompt.outputFormat'],
                'output_format_id' => $outputFormat->id,
                'team_id' => Auth::user()->current_team_id,
                's_fields' => $outputFormat?->extraFields->pluck('name', 'key')->toArray() ?? [], //TODO change if used several job types
            ]
        ));

        return Inertia::render('App/Listings/OutputFormatListings', [
            'jobListings' => $jobListings,
            'currentOutputFormat' => $outputFormat,
            'listingsGroupByOutputFormat' => JobListing::groupByOutputFormat(Auth::user()->current_team_id),
            'filters' => [
                'jobs' => Auth::user()->team->jobs()->statusesForListings()->withOutputFormat($outputFormat->id)->orderBy('name', 'asc')->get(),
                'jobTypes' => OutputFormat::getActiveTypesWithNames(),
                'outputLanguages' => Job::outputLangs(),
                'listingStatuses' => JobListing::getStatusesWithNames(),
                'teamUsers' => Auth::user()->team->allUsers(),
            ],
            'jobTypesNames' => Outputformat::getTypesWithNames(),
            'extraOutputFields' => $outputFormat?->extraFields ?? [],
            'amazonCredentials' => Auth::user()->team->credentials()->with('marketplaces')->get(),
            'amazonMarketplaces' => AmazonMarketplace::all(),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request, OutputFormat $outputFormat)
    {
        return response()->json(
            [
                'jobListings' => JobListingRepository::find(array_merge($request->all(),
                    [
                        'with' => ['job.prompt.outputFormat'],
                        'output_format_id' => $outputFormat->id,
                        'team_id' => Auth::user()->current_team_id,
                        's_fields' => $outputFormat?->extraFields->pluck('name', 'key')->toArray() ?? [],
                    ]
                )),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(JobListing $jobListing)
    {
        $this->authorize('access', $jobListing);

        $jobListing = $jobListing->load(['job.prompt.outputFormat.activeFields', 'assignedUser']);

        if ($jobListing->status === JobListing::STATUS_ERROR) {
            $jobListing->append('error_content_data');
        }

        return Inertia::render('App/Listings/Show', [
            'listing' => $jobListing,
            'listingStatuses' => JobListing::getStatusesWithNames(),
            'teamUsers' => Auth::user()->team->allUsers(),
        ]);
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function assignmentAction(ListingAssignmentRequest $request)
    {
        $data = $request->validated();

        foreach ($data['ids'] as $id) {
            $jobListing = JobListing::find($id);

            if ($jobListing && Auth::user()->can('access', $jobListing)) {
                JobListingService::updateAssignmentAction($jobListing,
                    [
                        'status' => array_key_exists('status', $data) ? $data['status'] : $jobListing->status,
                        'assigned_user_id' => array_key_exists('user_id', $data) ? $data['user_id'] : $jobListing->assigned_user_id,
                    ]
                );
            } else {
                Log::error('User (ID: '.Auth::user()->id.') does not have permission to UPDATE listing (ID: '.$id.').');
            }
        }

        return back()->with('flash.success', __('app/controller/listing.assignmentActionResult'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function transferAction(Request $request)
    {
        try {
            JobListingService::transferListingsList($request->all());

            return back()->with('flash.success', 'Successfully transferred');
        } catch (AmazonException $e) {
            return back()->with('flash.error', 'Error while transferring. '.$e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function downloadSelected(Request $request)
    {
        $jobListings = JobListingRepository::find(
            [
                'filters' => ['ids' => $request->ids],
                'perPage' => PER_PAGE_ALL,
            ]
        )->data
            ->filter(function ($jobListing) {
                return Auth::user()->can('access', $jobListing);
            });

        return Excel::download(new ListingsExport($jobListings, $jobListings->first()?->outputFormat?->downloadListingFields ?? []), 'listings.xlsx');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function destroyListings(Request $request)
    {
        $ids = $request->ids && is_array($request->ids) ? $request->ids : [];

        foreach ($ids as $id) {
            $jobListing = JobListing::find($id);

            if ($jobListing && Auth::user()->can('access', $jobListing)) {
                JobListingService::destroy($jobListing);
            } else {
                Log::error('User (ID: '.Auth::user()->id.') does not have permission to DELETE listing (ID: '.$jobListing->id.').');
            }
        }

        return back()->with('flash.success', __('app/controller/listing.selectedListingsDeleted'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function updateFieldData(Request $request, JobListing $jobListing)
    {
        $this->authorize('access', $jobListing);

        JobListingService::updateFieldData($jobListing, $request->all());

        return back()->with('flash.success', __('app/controller/listing.updateData'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function redoFieldData(Request $request, JobListing $jobListing)
    {
        $this->authorize('access', $jobListing);

        JobListingService::redoFieldData($jobListing, $request->all());

        return back()->with('flash.success', __('/app/controller/listing.updateData'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, JobListing $jobListing)
    {
        $this->authorize('access', $jobListing);

        JobListingService::updateStatus($jobListing, $request->all());

        return back()->with('flash.success', __('app/controller/listing.updateStatus'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function updateAssignedUser(Request $request, JobListing $jobListing)
    {
        $this->authorize('access', $jobListing);

        JobListingService::updateAssignedUser($jobListing, $request->all());

        return back()->with('flash.success', __('app/controller/listing.assignedToUser'));
    }
}
