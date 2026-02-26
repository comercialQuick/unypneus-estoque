<?php
namespace App\Http\Controllers;

use App\Models\{StockLot, Warehouse};
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Warehouse::orderBy('name')->get();
        $query = StockLot::with(['tire', 'warehouse', 'supplier'])
            ->where('quantity_available', '>', 0);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('tire', function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('warehouse_id')->orderByDesc('created_at')->paginate(25);

        // Summary by warehouse
        $summary = StockLot::where('quantity_available', '>', 0)
            ->selectRaw('warehouse_id, SUM(quantity_available) as total_qty, SUM(quantity_available * unit_cost_gross) as total_value')
            ->groupBy('warehouse_id')
            ->with('warehouse')
            ->get();

        return view('stock.index', compact('items', 'warehouses', 'summary'));
    }
}
