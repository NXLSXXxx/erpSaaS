<?php

namespace App\Http\Controllers;

use App\Models\StockBalance;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;

class InventoryAlertController extends Controller
{
    public function index()
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        $lowStock = StockBalance::where('stock_balances.company_id', $company->id)->join('products', 'products.id', '=', 'stock_balances.product_id')->join('warehouses', 'warehouses.id', '=', 'stock_balances.warehouse_id')->where('warehouses.branch_id', session('branch_id'))->whereColumn('stock_balances.quantity', '<=', 'products.min_stock')->select('products.name', 'products.sku', 'products.min_stock', 'stock_balances.quantity', 'warehouses.name as warehouse_name')->orderBy('stock_balances.quantity')->get();
        $expiring = StockMovement::where('stock_movements.company_id', $company->id)->whereNotNull('expires_at')->whereBetween('expires_at', [today(), today()->addDays(30)])->where('quantity', '>', 0)->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->with(['product', 'warehouse'])->orderBy('expires_at')->get();

        return view('inventory-alerts.index', compact('lowStock', 'expiring'));
    }
}
