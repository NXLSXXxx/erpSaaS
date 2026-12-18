<?php

namespace App\Http\Controllers;

use App\Services\DashboardReportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardReportService $reports) {}

    public function index(): View
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();

        return view('dashboard', ['company' => $company, 'summary' => $this->reports->summary($company)]);
    }
}
