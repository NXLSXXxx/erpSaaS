<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockBalance;
use Illuminate\Support\Carbon;

class DashboardReportService
{
    public function summary(Company $company): array
    {
        $from = Carbon::now()->startOfMonth();

        return [
            'sales_total' => (float) Sale::where('company_id', $company->id)->where('sold_at', '>=', $from)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('total'),
            'sales_count' => Sale::where('company_id', $company->id)->where('sold_at', '>=', $from)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->count(),
            'purchases_total' => (float) Purchase::where('company_id', $company->id)->where('received_at', '>=', $from)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('total'),
            'payables_total' => (float) Purchase::where('company_id', $company->id)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->sum('balance_due'),
            'low_stock_count' => StockBalance::query()->join('products', 'products.id', '=', 'stock_balances.product_id')->join('warehouses', 'warehouses.id', '=', 'stock_balances.warehouse_id')->where('stock_balances.company_id', $company->id)->where('warehouses.branch_id', session('branch_id'))->whereColumn('stock_balances.quantity', '<=', 'products.min_stock')->count(),
            'products_count' => Product::where('company_id', $company->id)->where('active', true)->count(),
            'top_products' => Sale::where('sales.company_id', $company->id)->where('sales.sold_at', '>=', $from)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->join('sale_items', 'sale_items.sale_id', '=', 'sales.id')->join('products', 'products.id', '=', 'sale_items.product_id')->selectRaw('products.name, SUM(sale_items.quantity) as quantity, SUM(sale_items.total) as total')->groupBy('products.id', 'products.name')->orderByDesc('quantity')->limit(5)->get(),
        ];
    }
}
