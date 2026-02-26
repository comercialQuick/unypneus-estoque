<?php
namespace App\Http\Controllers;

use App\Models\{Receipt, NfeInvoice, Warehouse, Carrier, StockLot, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    public function index()
    {
        $items = Receipt::with(['invoice.supplier', 'warehouse', 'receivedBy'])
            ->orderByDesc('receipt_date')->paginate(20);
        return view('receipts.index', compact('items'));
    }

    public function create(Request $request)
    {
        $nfe = NfeInvoice::with('items.tire')->findOrFail($request->nfe_id);
        $warehouses = Warehouse::orderBy('name')->get();
        $carriers = Carrier::orderBy('legal_name')->get();
        return view('receipts.form', compact('nfe', 'warehouses', 'carriers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nfe_invoice_id' => 'required|exists:nfe_invoices,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'receipt_date' => 'required|date',
            'company_freight_total' => 'nullable|numeric',
            'company_freight_carrier_id' => 'nullable|exists:carriers,id',
            'company_freight_cte' => 'nullable|max:44',
            'allocation_method' => 'nullable|max:20',
            'notes' => 'nullable',
        ]);
        $data['received_by_id'] = Auth::id();

        $nfe = NfeInvoice::with('items')->findOrFail($data['nfe_invoice_id']);

        DB::transaction(function () use ($data, $nfe) {
            $receipt = Receipt::create($data);

            // Calculate extra costs per unit
            $totalQty = $nfe->items->sum('quantity');
            $invoiceExtra = ($nfe->v_frete ?? 0) + ($nfe->v_seg ?? 0) + ($nfe->v_outro ?? 0) - ($nfe->v_desc ?? 0);
            $companyFreight = $data['company_freight_total'] ?? 0;
            $extraPerUnit = $totalQty > 0 ? $invoiceExtra / $totalQty : 0;
            $freightPerUnit = $totalQty > 0 ? $companyFreight / $totalQty : 0;

            foreach ($nfe->items as $item) {
                $unitCost = $item->unit_price + $extraPerUnit + $freightPerUnit;

                $lot = StockLot::create([
                    'receipt_id' => $receipt->id,
                    'nfe_item_id' => $item->id,
                    'supplier_id' => $nfe->supplier_id,
                    'tire_id' => $item->tire_id,
                    'warehouse_id' => $data['warehouse_id'],
                    'purchase_unit_price' => $item->unit_price,
                    'unit_cost_gross' => $unitCost,
                    'allocated_invoice_extra' => $extraPerUnit,
                    'allocated_company_freight' => $freightPerUnit,
                    'quantity_received' => $item->quantity,
                    'quantity_available' => $item->quantity,
                ]);

                StockMovement::create([
                    'kind' => 'IN',
                    'movement_date' => $data['receipt_date'],
                    'warehouse_id' => $data['warehouse_id'],
                    'lot_id' => $lot->id,
                    'tire_id' => $item->tire_id,
                    'quantity' => $item->quantity,
                    'performed_by_id' => $data['received_by_id'],
                    'reference' => 'NF-e #' . $nfe->number,
                ]);
            }
        });

        return redirect()->route('nfe.show', $nfe)->with('success', 'Recebimento registrado! Lotes de estoque criados automaticamente.');
    }

    public function show(Receipt $receipt)
    {
        $receipt->load(['invoice.supplier', 'warehouse', 'receivedBy', 'freightCarrier', 'stockLots.tire']);
        return view('receipts.show', compact('receipt'));
    }

    public function destroy(Receipt $receipt)
    {
        DB::transaction(function () use ($receipt) {
            StockMovement::where('lot_id', $receipt->stockLots->pluck('id'))->delete();
            $receipt->stockLots()->delete();
            $receipt->delete();
        });
        return redirect()->route('receipts.index')->with('success', 'Recebimento excluído.');
    }
}
