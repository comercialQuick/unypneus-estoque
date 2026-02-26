<?php
namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() { return view('suppliers.index', ['items' => Supplier::orderBy('legal_name')->paginate(20)]); }
    public function create() { return view('suppliers.form', ['item' => new Supplier()]); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'legal_name' => 'required|max:250', 'trade_name' => 'nullable|max:250',
            'cnpj' => 'nullable|max:18', 'ie' => 'nullable|max:30',
            'address' => 'nullable|max:250', 'city' => 'nullable|max:120',
            'uf' => 'nullable|max:2', 'country' => 'nullable|max:80',
        ]);
        Supplier::create($data);
        return redirect()->route('suppliers.index')->with('success', 'Fornecedor criado com sucesso.');
    }

    public function edit(Supplier $supplier) { return view('suppliers.form', ['item' => $supplier]); }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'legal_name' => 'required|max:250', 'trade_name' => 'nullable|max:250',
            'cnpj' => 'nullable|max:18', 'ie' => 'nullable|max:30',
            'address' => 'nullable|max:250', 'city' => 'nullable|max:120',
            'uf' => 'nullable|max:2', 'country' => 'nullable|max:80',
        ]);
        $supplier->update($data);
        return redirect()->route('suppliers.index')->with('success', 'Fornecedor atualizado.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Fornecedor excluído.');
    }
}
