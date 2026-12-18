<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchContextController extends Controller
{
    public function switch(Request $request)
    {
        $data = $request->validate(['branch_id' => ['required', 'integer']]);
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        abort_unless(Auth::user()->accessibleBranches($company)->contains('id', (int) $data['branch_id']), 403);
        $request->session()->put('branch_id', $data['branch_id']);

        return back()->with('success', 'Sucursal activa actualizada.');
    }
}
