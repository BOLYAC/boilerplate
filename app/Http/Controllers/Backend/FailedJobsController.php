<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class FailedJobsController extends Controller
{
    public function index()
    {
        $jobs = DB::table('failed_jobs')->orderByDesc('id')->paginate(15);

        return view('backend.pages.failed_jobs.index', compact('jobs'));
    }

    public function retry(int $id)
    {
        Artisan::call('queue:retry', ['id' => $id]);

        return redirect()->route('admin.failed-jobs.index')->with('success', 'Job queued for retry.');
    }
}
