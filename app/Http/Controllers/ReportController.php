<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use App\Services\FinancialReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request, FinancialReportService $financialReports)
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        $from = $request->date('from')?->startOfDay() ?? now()->startOfMonth();
        $to = $request->date('to')?->endOfDay() ?? now()->endOfDay();
        $sales = Sale::where('company_id', $company->id)->whereBetween('sold_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')));
        $purchases = Purchase::where('company_id', $company->id)->whereBetween('received_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')));
        $topProducts = Sale::where('sales.company_id', $company->id)->whereBetween('sales.sold_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->join('sale_items', 'sale_items.sale_id', '=', 'sales.id')->join('products', 'products.id', '=', 'sale_items.product_id')->selectRaw('products.name, SUM(sale_items.quantity) as quantity, SUM(sale_items.total) as total')->groupBy('products.id', 'products.name')->orderByDesc('quantity')->limit(10)->get();

        return view('reports.index', ['from' => $from, 'to' => $to, 'salesTotal' => (float) $sales->sum('total'), 'salesCount' => $sales->count(), 'purchasesTotal' => (float) $purchases->sum('total'), 'payablesTotal' => (float) Purchase::where('company_id', $company->id)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('balance_due'), 'topProducts' => $topProducts, 'financial' => $financialReports->summary($company, $from, $to)]);
    }

    public function export(Request $request)
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        $from = $request->date('from')?->startOfDay() ?? now()->startOfMonth();
        $to = $request->date('to')?->endOfDay() ?? now()->endOfDay();
        $type = $request->string('type')->value();
        abort_unless(in_array($type, ['sales', 'purchases', 'expenses'], true), 422, 'Tipo de exportación no válido.');

        return response()->streamDownload(function () use ($company, $from, $to, $type) {
            $handle = fopen('php://output', 'w');
            if ($type === 'sales') {
                fputcsv($handle, ['Número', 'Cliente', 'Estado', 'Subtotal', 'IGV', 'Total', 'Pagado', 'Saldo', 'Fecha']);
                $rows = $company->sales()->with('customer')->whereBetween('sold_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->orderBy('sold_at')->get();
                foreach ($rows as $row) {
                    fputcsv($handle, [$row->number, $row->customer?->name ?? 'Consumidor final', $row->status, $row->subtotal, $row->tax, $row->total, $row->paid_amount, $row->balance_due, $row->sold_at->format('Y-m-d H:i:s')]);
                }
            } elseif ($type === 'purchases') {
                fputcsv($handle, ['Número', 'Proveedor', 'Estado', 'Subtotal', 'IGV', 'Total', 'Pagado', 'Saldo', 'Fecha']);
                $rows = $company->purchases()->with('supplier')->whereBetween('received_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->orderBy('received_at')->get();
                foreach ($rows as $row) {
                    fputcsv($handle, [$row->number, $row->supplier->name, $row->status, $row->subtotal, $row->tax, $row->total, $row->paid_amount, $row->balance_due, $row->received_at->format('Y-m-d H:i:s')]);
                }
            } else {
                fputcsv($handle, ['Fecha', 'Categoría', 'Descripción', 'Método', 'Importe']);
                $rows = $company->expenses()->where('branch_id', session('branch_id'))->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])->orderBy('expense_date')->get();
                foreach ($rows as $row) {
                    fputcsv($handle, [$row->expense_date->format('Y-m-d'), $row->category, $row->description, $row->payment_method, $row->amount]);
                }
            }
            fclose($handle);
        }, "erp-{$type}-{$from->format('Ymd')}-{$to->format('Ymd')}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
