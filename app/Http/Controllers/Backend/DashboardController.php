<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('backend.pages.dashboard', [
            'allUsers' => User::count(),
        ]);
    }
}
