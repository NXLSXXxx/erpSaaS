<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        $logs = AuditLog::where('company_id', $company->id)->when($request->action, fn ($query, $action) => $query->where('action', $action))->with('user')->latest()->paginate(25)->withQueryString();

        return view('audit-logs.index', compact('logs'));
    }
}
