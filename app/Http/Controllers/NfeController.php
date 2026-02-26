<?php
namespace App\Http\Controllers;

use App\Models\{NfeInvoice, NfeItem, Supplier, Carrier, Tire};
use Illuminate\Http\Request;

class NfeController extends Controller
{
    public function index(Request $request)
    {
        $query = NfeInvoice::with(['supplier', 'receipts']);
        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->whereDoesntHave('receipts');
            } elseif ($request->status === 'received') {
                $query->whereHas('receipts');
            }
        }
        $items = $query->orderByDesc('issue_datetime')->paginate(20);
        return view('nfe.index', compact('items'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('legal_name')->get();
        $carriers = Carrier::orderBy('legal_name')->get();
        return view('nfe.form', ['item' => new NfeInvoice(), 'suppliers' => $suppliers, 'carriers' => $carriers]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'access_key' => 'nullable|max:44', 'number' => 'required|max:20',
            'series' => 'nullable|max:5', 'issue_datetime' => 'nullable|date',
            'purchase_date' => 'nullable|date', 'supplier_id' => 'required|exists:suppliers,id',
            'v_prod' => 'nullable|numeric', 'v_nf' => 'nullable|numeric',
            'v_frete' => 'nullable|numeric', 'v_seg' => 'nullable|numeric',
            'v_desc' => 'nullable|numeric', 'v_outro' => 'nullable|numeric',
            'v_icms' => 'nullable|numeric', 'v_ipi' => 'nullable|numeric',
            'v_pis' => 'nullable|numeric', 'v_cofins' => 'nullable|numeric',
            'freight_mode' => 'nullable|max:20', 'carrier_id' => 'nullable|exists:carriers,id',
            'cte_number' => 'nullable|max:44', 'notes' => 'nullable',
        ]);
        $nfe = NfeInvoice::create($data);
        return redirect()->route('nfe.show', $nfe)->with('success', 'NF-e cadastrada com sucesso. Adicione os itens.');
    }

    public function show(NfeInvoice $nfe)
    {
        $nfe->load(['supplier', 'carrier', 'items.tire', 'receipts.warehouse']);
        $tires = Tire::orderBy('brand')->orderBy('model')->get();
        return view('nfe.show', compact('nfe', 'tires'));
    }

    public function edit(NfeInvoice $nfe)
    {
        $suppliers = Supplier::orderBy('legal_name')->get();
        $carriers = Carrier::orderBy('legal_name')->get();
        return view('nfe.form', ['item' => $nfe, 'suppliers' => $suppliers, 'carriers' => $carriers]);
    }

    public function update(Request $request, NfeInvoice $nfe)
    {
        $data = $request->validate([
            'access_key' => 'nullable|max:44', 'number' => 'required|max:20',
            'series' => 'nullable|max:5', 'issue_datetime' => 'nullable|date',
            'purchase_date' => 'nullable|date', 'supplier_id' => 'required|exists:suppliers,id',
            'v_prod' => 'nullable|numeric', 'v_nf' => 'nullable|numeric',
            'v_frete' => 'nullable|numeric', 'v_seg' => 'nullable|numeric',
            'v_desc' => 'nullable|numeric', 'v_outro' => 'nullable|numeric',
            'v_icms' => 'nullable|numeric', 'v_ipi' => 'nullable|numeric',
            'v_pis' => 'nullable|numeric', 'v_cofins' => 'nullable|numeric',
            'freight_mode' => 'nullable|max:20', 'carrier_id' => 'nullable|exists:carriers,id',
            'cte_number' => 'nullable|max:44', 'notes' => 'nullable',
        ]);
        $nfe->update($data);
        return redirect()->route('nfe.show', $nfe)->with('success', 'NF-e atualizada.');
    }

    public function destroy(NfeInvoice $nfe)
    {
        $nfe->items()->delete();
        $nfe->delete();
        return redirect()->route('nfe.index')->with('success', 'NF-e excluída.');
    }

    // NF-e Items
    public function storeItem(Request $request, NfeInvoice $nfe)
    {
        $data = $request->validate([
            'tire_id' => 'nullable|exists:tires,id',
            'supplier_product_code' => 'nullable|max:60', 'ean' => 'nullable|max:14',
            'description' => 'required|max:500', 'ncm' => 'nullable|max:10',
            'cfop' => 'nullable|max:6', 'unit' => 'nullable|max:6',
            'quantity' => 'required|numeric|min:0.001', 'unit_price' => 'required|numeric|min:0',
            'total' => 'nullable|numeric',
            'v_icms' => 'nullable|numeric', 'v_ipi' => 'nullable|numeric',
            'v_pis' => 'nullable|numeric', 'v_cofins' => 'nullable|numeric',
        ]);
        $data['invoice_id'] = $nfe->id;
        if (empty($data['total'])) {
            $data['total'] = $data['quantity'] * $data['unit_price'];
        }
        NfeItem::create($data);
        return redirect()->route('nfe.show', $nfe)->with('success', 'Item adicionado.');
    }

    public function destroyItem(NfeInvoice $nfe, NfeItem $item)
    {
        $item->delete();
        return redirect()->route('nfe.show', $nfe)->with('success', 'Item removido.');
    }
}
