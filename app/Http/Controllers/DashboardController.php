<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\Quotation;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'clientCount'      => Client::count(),
            'quotationCount'   => Quotation::count(),
            'projectCount'     => Project::count(),
            'approvedTotal'    => Quotation::where('status', 'approved')->sum('total_amount'),
            'recentQuotations' => Quotation::with('client')->latest()->limit(5)->get(),
            'recentProjects'   => Project::with('client')->latest()->limit(5)->get(),
        ]);
    }
}
