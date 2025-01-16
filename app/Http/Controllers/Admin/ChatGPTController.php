<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\Integration\Service\ChatGPT as ChatGPTService;
use App\Domain\Job\Facade\OutputFormatRepository;
use App\Domain\Job\Facade\PromptRepository;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputFormat;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RunChatGPTRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ChatGPTController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/ChatGPT/Index', [
            'outputFormats' => OutputFormatRepository::find($request->all())->data,
            'prompts' => PromptRepository::find($request->all())->data,
            'jobTypes' => Outputformat::getTypesWithNames(),
            'jobOutputLangs' => Job::outputLangs(),
            'translationMessageBlock' => "\n\n".__('app/service/jobPrompt.translationMessageBlock', [
                'language' => '{{output_lang}}',
            ]),
            'openai' => [
                'model' => config('revoic.openai.model'),
                'temperature' => config('revoic.openai.temperature'),
                'listingFunctionName' => ChatGPTService::LISTING_FUNCTION_NAME,
            ],
        ]);
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function run(RunChatGPTRequest $request)
    {
        Log::info('Running ChatGPT (user ID = '.Auth::user()->id.')');

        $input = $request->validated();

        $result = ChatGPT::body($input['request'])->withContext(['admin_user_id' => Auth::id()])->runListing();

        $blacklist_items = $input['blacklist_items'] ?? null;

        $data = (object) [
            'result_message' => $result,
            'job' => (object) [
                'output_lang' => 'en',
                'team_id' => Auth::user()->current_team_id,
            ],
        ];

        return response()->json(
            [
                'result' => $result,
                'formattedResult' => ChatGPT::parseResult($data, OutputFormat::find($input['output_format_id'] ?? null)?->activePropertiesFields ?? [], $blacklist_items),
                'message' => 'Success',
            ], 200);
    }
}
