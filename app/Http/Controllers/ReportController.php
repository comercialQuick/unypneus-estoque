<?php
namespace App\Http\Controllers;

use App\Models\{StockMovement, Warehouse};
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function movements(Request $request)
    {
        $warehouses = Warehouse::orderBy('name')->get();
        $query = StockMovement::with(['warehouse', 'tire', 'lot', 'performedBy']);

        if ($request->filled('kind')) {
            $query->where('kind', $request->kind);
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }

        $items = $query->orderByDesc('movement_date')->paginate(30);

        // Summary
        $totalIn = StockMovement::where('kind', 'IN')->sum('quantity');
        $totalOut = StockMovement::where('kind', 'OUT')->sum('quantity');

        return view('reports.movements', compact('items', 'warehouses', 'totalIn', 'totalOut'));
    }
}
