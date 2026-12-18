<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashRegisterController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $company = $this->company();

        return view('cash.index', ['open' => CashRegister::where('company_id', $company->id)->where('user_id', Auth::id())->where('status', 'open')->latest()->first(), 'warehouses' => Warehouse::where('company_id', $company->id)->where('branch_id', session('branch_id'))->where('active', true)->get()]);
    }

    public function open(Request $request)
    {
        $company = $this->company();
        $data = $request->validate(['warehouse_id' => ['required', 'integer'], 'opening_amount' => ['required', 'numeric', 'min:0']]);
        if (CashRegister::where('company_id', $company->id)->where('user_id', Auth::id())->where('status', 'open')->exists()) {
            return back()->withErrors(['cash' => 'Ya tienes una caja abierta.']);
        } CashRegister::create(['company_id' => $company->id, 'warehouse_id' => Warehouse::where('company_id', $company->id)->where('branch_id', session('branch_id'))->findOrFail($data['warehouse_id'])->id, 'user_id' => Auth::id(), 'status' => 'open', 'opening_amount' => $data['opening_amount'], 'opened_at' => now()]);

        return back()->with('success', 'Caja abierta correctamente.');
    }

    public function close(Request $request, CashRegister $cashRegister)
    {
        abort_unless($cashRegister->company_id === $this->company()->id && $cashRegister->user_id === Auth::id() && $cashRegister->status === 'open' && $cashRegister->warehouse()->where('branch_id', session('branch_id'))->exists(), 404);
        $data = $request->validate(['closing_amount' => ['required', 'numeric', 'min:0']]);
        $cashIn = $cashRegister->movements()->whereIn('type', ['sale', 'income'])->sum('amount');
        $cashOut = $cashRegister->movements()->whereIn('type', ['purchase', 'expense', 'withdrawal'])->sum('amount');
        $expected = round((float) $cashRegister->opening_amount + (float) $cashIn - (float) $cashOut, 2);
        $closing = round((float) $data['closing_amount'], 2);
        $cashRegister->update(['status' => 'closed', 'closing_amount' => $closing, 'expected_closing_amount' => $expected, 'difference_amount' => round($closing - $expected, 2), 'closed_at' => now()]);

        return back()->with('success', 'Caja cerrada correctamente. Diferencia: S/ '.number_format($closing - $expected, 2));
    }
}
