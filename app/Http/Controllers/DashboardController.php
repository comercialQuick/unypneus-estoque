<?php
namespace App\Http\Controllers;

use App\Models\{StockLot, NfeInvoice, SaleOrder, Warehouse, StockMovement, Tire};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStock = StockLot::sum('quantity_available');
        $totalValue = StockLot::selectRaw('SUM(quantity_available * unit_cost_gross) as total')->value('total') ?? 0;
        $totalNfe = NfeInvoice::count();
        $pendingNfe = NfeInvoice::whereDoesntHave('receipts')->count();
        $totalSales = SaleOrder::count();
        $totalCustomValue = SaleOrder::with('lines')->get()->sum('total');

        $warehouses = Warehouse::withSum('stockLots as total_qty', 'quantity_available')->get();

        $recentMovements = StockMovement::with(['warehouse', 'tire', 'performedBy'])
            ->orderByDesc('movement_date')->limit(10)->get();

        $recentSales = SaleOrder::with(['customer', 'warehouse'])
            ->orderByDesc('sale_date')->limit(5)->get();

        return view('dashboard.index', compact(
            'totalStock', 'totalValue', 'totalNfe', 'pendingNfe',
            'totalSales', 'totalCustomValue', 'warehouses',
            'recentMovements', 'recentSales'
        ));
    }
}
