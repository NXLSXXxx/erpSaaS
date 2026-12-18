<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $company = $this->company();

        $branch = session('branch_id');

        return view('accounts.index', ['receivables' => $company->sales()->with('customer')->where('balance_due', '>', 0)->whereHas('warehouse', fn ($query) => $query->where('branch_id', $branch))->latest('sold_at')->paginate(15, ['*'], 'receivables_page'), 'payables' => $company->purchases()->with('supplier')->where('balance_due', '>', 0)->whereHas('warehouse', fn ($query) => $query->where('branch_id', $branch))->latest('received_at')->paginate(15, ['*'], 'payables_page')]);
    }

    public function paySale(Request $request, Sale $sale)
    {
        $company = $this->company();
        abort_unless($sale->company_id === $company->id && $sale->warehouse()->where('branch_id', session('branch_id'))->exists(), 404);
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:.01'], 'method' => ['required', 'in:cash,transfer,card']]);
        if ((float) $data['amount'] > (float) $sale->balance_due) {
            throw ValidationException::withMessages(['amount' => 'El abono supera el saldo pendiente.']);
        }
        $register = $data['method'] === 'cash' ? $this->cashRegisterFor($company, $sale->warehouse_id) : null;
        if ($data['method'] === 'cash' && ! $register) {
            return back()->withErrors(['method' => 'Debes tener una caja abierta para registrar un abono en efectivo.'])->withInput();
        }
        DB::transaction(function () use ($sale, $data, $company, $register) {
            $sale->payments()->create(['company_id' => $company->id, 'method' => $data['method'], 'amount' => $data['amount'], 'paid_at' => now()]);
            $paid = (float) $sale->paid_amount + (float) $data['amount'];
            $sale->update(['paid_amount' => $paid, 'balance_due' => max(0, (float) $sale->total - $paid), 'payment_status' => $paid >= (float) $sale->total ? 'paid' : 'partial']);
            if ($register) {
                CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $register->id, 'user_id' => Auth::id(), 'type' => 'sale', 'amount' => $data['amount'], 'sale_id' => $sale->id, 'occurred_at' => now()]);
            }
        });

        return back()->with('success', 'Abono de cliente registrado.');
    }

    public function payPurchase(Request $request, Purchase $purchase)
    {
        $company = $this->company();
        abort_unless($purchase->company_id === $company->id && $purchase->warehouse()->where('branch_id', session('branch_id'))->exists(), 404);
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:.01'], 'method' => ['required', 'in:cash,transfer,card']]);
        if ((float) $data['amount'] > (float) $purchase->balance_due) {
            throw ValidationException::withMessages(['amount' => 'El abono supera el saldo pendiente.']);
        }
        $register = $data['method'] === 'cash' ? $this->cashRegisterFor($company, $purchase->warehouse_id) : null;
        if ($data['method'] === 'cash' && ! $register) {
            return back()->withErrors(['method' => 'Debes tener una caja abierta para registrar un pago en efectivo.'])->withInput();
        }
        DB::transaction(function () use ($purchase, $data, $company, $register) {
            $purchase->payments()->create(['company_id' => $company->id, 'method' => $data['method'], 'amount' => $data['amount'], 'paid_at' => now()]);
            $paid = (float) $purchase->paid_amount + (float) $data['amount'];
            $purchase->update(['paid_amount' => $paid, 'balance_due' => max(0, (float) $purchase->total - $paid), 'payment_status' => $paid >= (float) $purchase->total ? 'paid' : 'partial']);
            if ($register) {
                CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $register->id, 'user_id' => Auth::id(), 'type' => 'purchase', 'amount' => $data['amount'], 'purchase_id' => $purchase->id, 'occurred_at' => now()]);
            }
        });

        return back()->with('success', 'Abono a proveedor registrado.');
    }

    private function cashRegisterFor(Company $company, int $warehouseId): ?CashRegister
    {
        return CashRegister::where('company_id', $company->id)->where('warehouse_id', $warehouseId)->where('user_id', Auth::id())->where('status', 'open')->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->latest()->first();
    }
}
