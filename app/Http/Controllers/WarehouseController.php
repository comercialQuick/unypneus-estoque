<?php
namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index() { return view('warehouses.index', ['items' => Warehouse::orderBy('name')->paginate(20)]); }
    public function create() { return view('warehouses.form', ['item' => new Warehouse()]); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:120', 'city' => 'nullable|max:120',
            'state' => 'nullable|max:2', 'address' => 'nullable|max:250',
        ]);
        Warehouse::create($data);
        return redirect()->route('warehouses.index')->with('success', 'Depósito criado com sucesso.');
    }

    public function edit(Warehouse $warehouse) { return view('warehouses.form', ['item' => $warehouse]); }

    public function update(Request $request, Warehouse $warehouse)
    {
        $data = $request->validate([
            'name' => 'required|max:120', 'city' => 'nullable|max:120',
            'state' => 'nullable|max:2', 'address' => 'nullable|max:250',
        ]);
        $warehouse->update($data);
        return redirect()->route('warehouses.index')->with('success', 'Depósito atualizado.');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'Depósito excluído.');
    }
}
