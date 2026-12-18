<?php

namespace App\Http\Controllers;

use App\Models\BankTransaction;
use App\Models\CashMovement;
use App\Models\Company;
use App\Services\BankReconciliationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class BankTransactionController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $company = $this->company();

        return view('bank-transactions.index', ['transactions' => $company->bankTransactions()->where('branch_id', session('branch_id'))->latest('transaction_date')->paginate(20), 'unreconciledCash' => CashMovement::where('company_id', $company->id)->whereDoesntHave('bankTransaction')->whereHas('cashRegister.warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->latest('occurred_at')->limit(50)->get()]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $data = $request->validate(['bank_name' => ['required', 'string', 'max:100'], 'account_number' => ['nullable', 'string', 'max:50'], 'transaction_date' => ['required', 'date'], 'reference' => ['nullable', 'string', 'max:100'], 'description' => ['nullable', 'string'], 'income' => ['nullable', 'numeric', 'min:0'], 'expense' => ['nullable', 'numeric', 'min:0']]);
        $company->bankTransactions()->create([...$data, 'branch_id' => session('branch_id')]);

        return back()->with('success', 'Movimiento bancario registrado.');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:5120']]);
        $company = $this->company();
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headerRow = fgetcsv($handle);
        abort_unless($headerRow !== false, 422, 'El CSV está vacío.');
        $headers = array_map(fn ($header) => strtolower(trim((string) $header)), $headerRow);
        $required = ['bank_name', 'transaction_date', 'income', 'expense'];
        abort_unless(count(array_diff($required, $headers)) === 0, 422, 'El CSV debe incluir bank_name, transaction_date, income y expense.');
        $imported = 0;
        $skipped = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }
            $record = array_combine($headers, array_slice(array_pad($row, count($headers), null), 0, count($headers)));
            try {
                $transactionDate = Carbon::parse($record['transaction_date']);
                $income = (float) ($record['income'] ?? 0);
                $expense = (float) ($record['expense'] ?? 0);
                if ($income < 0 || $expense < 0) {
                    throw new \InvalidArgumentException('Los importes no pueden ser negativos.');
                }
            } catch (\Throwable $exception) {
                fclose($handle);

                $rowNumber = $imported + 2;

                return back()->withErrors(['file' => "Fila {$rowNumber}: fecha o importe inválido ({$exception->getMessage()})."]);
            }
            $attributes = ['branch_id' => session('branch_id'), 'bank_name' => trim((string) $record['bank_name']), 'account_number' => $record['account_number'] ?? null, 'transaction_date' => $transactionDate->toDateString(), 'reference' => $record['reference'] ?? null, 'description' => $record['description'] ?? null, 'income' => $income, 'expense' => $expense];
            $duplicateQuery = $company->bankTransactions()->where('branch_id', $attributes['branch_id'])->where('bank_name', $attributes['bank_name'])->whereDate('transaction_date', $attributes['transaction_date'])->where('income', $income)->where('expense', $expense);
            if ($attributes['reference']) {
                $duplicateQuery->where('reference', $attributes['reference']);
            } else {
                $duplicateQuery->whereNull('reference');
            }
            if ($duplicateQuery->exists()) {
                $skipped++;

                continue;
            }
            $company->bankTransactions()->create($attributes);
            $imported++;
        }
        fclose($handle);

        return back()->with('success', "Se importaron {$imported} movimientos bancarios. Omitidos por duplicado: {$skipped}.");
    }

    public function reconcile(Request $request, BankTransaction $bankTransaction, BankReconciliationService $service)
    {
        $company = $this->company();
        abort_unless($bankTransaction->company_id === $company->id && (int) $bankTransaction->branch_id === (int) session('branch_id'), 404);
        $data = $request->validate(['cash_movement_id' => ['required', 'integer']]);
        $movement = CashMovement::where('company_id', $company->id)->whereHas('cashRegister.warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->findOrFail($data['cash_movement_id']);
        $service->reconcile($bankTransaction, $movement);

        return back()->with('success', 'Movimiento conciliado correctamente.');
    }
}
