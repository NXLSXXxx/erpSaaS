<?php

namespace App\Services;

use App\Models\CashMovement;
use App\Models\Company;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FinancialReportService
{
    public function summary(Company $company, Carbon $from, Carbon $to): array
    {
        $sales = (float) Sale::where('company_id', $company->id)->whereBetween('sold_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('total');
        $purchases = (float) Purchase::where('company_id', $company->id)->whereBetween('received_at', [$from, $to])->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('total');
        $cashIn = (float) CashMovement::where('company_id', $company->id)->whereIn('type', ['sale', 'income'])->whereBetween('occurred_at', [$from, $to])->whereHas('cashRegister.warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('amount');
        $cashOut = (float) CashMovement::where('company_id', $company->id)->whereIn('type', ['expense', 'withdrawal', 'purchase'])->whereBetween('occurred_at', [$from, $to])->whereHas('cashRegister.warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('amount');
        $grossProfit = (float) DB::table('sale_items')->join('sales', 'sales.id', '=', 'sale_items.sale_id')->join('products', 'products.id', '=', 'sale_items.product_id')->join('warehouses', 'warehouses.id', '=', 'sales.warehouse_id')->where('sales.company_id', $company->id)->where('warehouses.branch_id', session('branch_id'))->whereBetween('sales.sold_at', [$from, $to])->selectRaw('COALESCE(SUM(((sale_items.unit_price - products.purchase_price) * sale_items.quantity) - sale_items.discount), 0) as value')->value('value');
        $salesTax = (float) DB::table('sale_items')->join('sales', 'sales.id', '=', 'sale_items.sale_id')->join('warehouses', 'warehouses.id', '=', 'sales.warehouse_id')->where('sales.company_id', $company->id)->where('warehouses.branch_id', session('branch_id'))->whereBetween('sales.sold_at', [$from, $to])->sum('sale_items.tax');
        $purchaseTax = (float) DB::table('purchase_items')->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')->join('warehouses', 'warehouses.id', '=', 'purchases.warehouse_id')->where('purchases.company_id', $company->id)->where('warehouses.branch_id', session('branch_id'))->whereBetween('purchases.received_at', [$from, $to])->sum('purchase_items.tax');

        return ['sales' => $sales, 'purchases' => $purchases, 'cash_in' => $cashIn, 'cash_out' => $cashOut, 'net_cash' => $cashIn - $cashOut, 'accounts_payable' => (float) Purchase::where('company_id', $company->id)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('balance_due'), 'gross_profit' => $grossProfit, 'gross_margin_pct' => $sales > 0 ? ($grossProfit / $sales) * 100 : 0, 'sales_tax' => $salesTax, 'purchase_tax' => $purchaseTax, 'tax_balance' => $salesTax - $purchaseTax];
    }
}
