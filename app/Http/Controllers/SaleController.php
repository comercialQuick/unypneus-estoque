<?php
namespace App\Http\Controllers;

use App\Models\{SaleOrder, SaleLine, StockLot, StockMovement, Customer, Warehouse, Carrier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $items = SaleOrder::with(['customer', 'warehouse', 'lines'])
            ->orderByDesc('sale_date')->paginate(20);
        return view('sales.index', compact('items'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        $carriers = Carrier::orderBy('legal_name')->get();
        $lots = StockLot::with(['tire', 'warehouse'])
            ->where('quantity_available', '>', 0)
            ->orderBy('warehouse_id')->get();
        return view('sales.form', compact('customers', 'warehouses', 'carriers', 'lots'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'sale_date' => 'required|date',
            'delivery_type' => 'required|in:PICKUP,UNY_DELIVERY,CARRIER_DELIVERY',
            'delivery_address' => 'nullable|max:300',
            'carrier_id' => 'nullable|exists:carriers,id',
            'freight_total' => 'nullable|numeric',
            'pickup_by_name' => 'nullable|max:200',
            'pickup_by_document' => 'nullable|max:20',
            'notes' => 'nullable',
            'lines' => 'required|array|min:1',
            'lines.*.lot_id' => 'required|exists:stock_lots,id',
            'lines.*.quantity' => 'required|numeric|min:1',
            'lines.*.unit_sale_price' => 'required|numeric|min:0',
        ]);
        $data['sold_by_id'] = Auth::id();

        DB::transaction(function () use ($data) {
            $order = SaleOrder::create(collect($data)->except('lines')->toArray());

            foreach ($data['lines'] as $lineData) {
                $lot = StockLot::findOrFail($lineData['lot_id']);
                if ($lineData['quantity'] > $lot->quantity_available) {
                    throw new \Exception("Quantidade excede o disponível no lote #{$lot->id}");
                }

                SaleLine::create([
                    'sale_order_id' => $order->id,
                    'lot_id' => $lineData['lot_id'],
                    'quantity' => $lineData['quantity'],
                    'unit_sale_price' => $lineData['unit_sale_price'],
                ]);

                $lot->decrement('quantity_available', $lineData['quantity']);

                StockMovement::create([
                    'kind' => 'OUT',
                    'movement_date' => $data['sale_date'],
                    'warehouse_id' => $data['warehouse_id'],
                    'lot_id' => $lot->id,
                    'tire_id' => $lot->tire_id,
                    'quantity' => $lineData['quantity'],
                    'performed_by_id' => $data['sold_by_id'],
                    'reference' => 'Venda #' . ($order->id),
                ]);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Venda registrada com sucesso!');
    }

    public function show(SaleOrder $sale)
    {
        $sale->load(['customer', 'warehouse', 'soldBy', 'carrier', 'lines.lot.tire']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(SaleOrder $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->lines as $line) {
                $line->lot->increment('quantity_available', $line->quantity);
                StockMovement::where('reference', 'Venda #' . $sale->id)->delete();
            }
            $sale->lines()->delete();
            $sale->delete();
        });
        return redirect()->route('sales.index')->with('success', 'Venda excluída e estoque restaurado.');
    }
}
