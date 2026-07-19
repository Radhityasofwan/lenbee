<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        return view('owner.reports.index');
    }

    public function export()
    {
        return response('Report export: coming soon', 200);
    }
}
