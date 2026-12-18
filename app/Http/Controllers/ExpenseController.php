<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $expenses = $this->company()->expenses()->where('branch_id', session('branch_id'))->latest('expense_date')->paginate(20);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $company = $this->company();

        return view('expenses.create', ['registers' => CashRegister::where('company_id', $company->id)->where('user_id', Auth::id())->where('status', 'open')->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->get()]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $data = $request->validate(['category' => ['required', 'string', 'max:80'], 'description' => ['required', 'string', 'max:200'], 'amount' => ['required', 'numeric', 'min:.01'], 'payment_method' => ['required', 'in:cash,transfer,card'], 'cash_register_id' => ['nullable', 'integer'], 'expense_date' => ['required', 'date']]);
        $register = ! empty($data['cash_register_id'])
            ? CashRegister::where('company_id', $company->id)->where('id', $data['cash_register_id'])->where('user_id', Auth::id())->where('status', 'open')->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->first()
            : null;
        if (! empty($data['cash_register_id']) && ! $register) {
            return back()->withErrors(['cash_register_id' => 'La caja no pertenece a la sucursal activa.'])->withInput();
        }
        if ($data['payment_method'] === 'cash' && empty($data['cash_register_id'])) {
            return back()->withErrors(['cash_register_id' => 'Selecciona una caja abierta para un gasto en efectivo.'])->withInput();
        }
        DB::transaction(function () use ($company, $data, $register) {
            $expense = $company->expenses()->create(['branch_id' => session('branch_id'), 'cash_register_id' => $register?->id, 'user_id' => Auth::id(), 'category' => $data['category'], 'description' => $data['description'], 'amount' => $data['amount'], 'payment_method' => $data['payment_method'], 'expense_date' => $data['expense_date']]);
            if (! empty($data['cash_register_id'])) {
                CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $data['cash_register_id'], 'user_id' => Auth::id(), 'type' => 'expense', 'amount' => $data['amount'], 'reason' => $expense->description, 'occurred_at' => now()]);
            }
        });

        return redirect()->route('expenses.index')->with('success', 'Gasto registrado correctamente.');
    }
}
