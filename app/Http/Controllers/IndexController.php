<?php

namespace App\Http\Controllers;

use App\Domain\Job\Model\Job;
use Inertia\Inertia;

class IndexController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Landing/Index', [
            'title' => 'REVOIC',
            'freeListing' => [
                'jobOutputLangs' => Job::outputLangs(),
            ],
        ]);
    }
}
