<?php
namespace App\Http\Controllers;

use App\Models\Manufacturer;
use Illuminate\Http\Request;

class ManufacturerController extends Controller
{
    public function index()
    {
        $items = Manufacturer::orderBy('name')->paginate(20);
        return view('manufacturers.index', compact('items'));
    }

    public function create()
    {
        return view('manufacturers.form', ['item' => new Manufacturer()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:200',
            'country' => 'nullable|max:100',
            'state' => 'nullable|max:100',
            'is_imported' => 'nullable|boolean',
        ]);
        $data['is_imported'] = $request->has('is_imported');
        Manufacturer::create($data);
        return redirect()->route('manufacturers.index')->with('success', 'Fabricante criado com sucesso.');
    }

    public function edit(Manufacturer $manufacturer)
    {
        return view('manufacturers.form', ['item' => $manufacturer]);
    }

    public function update(Request $request, Manufacturer $manufacturer)
    {
        $data = $request->validate([
            'name' => 'required|max:200',
            'country' => 'nullable|max:100',
            'state' => 'nullable|max:100',
            'is_imported' => 'nullable|boolean',
        ]);
        $data['is_imported'] = $request->has('is_imported');
        $manufacturer->update($data);
        return redirect()->route('manufacturers.index')->with('success', 'Fabricante atualizado.');
    }

    public function destroy(Manufacturer $manufacturer)
    {
        $manufacturer->delete();
        return redirect()->route('manufacturers.index')->with('success', 'Fabricante excluído.');
    }
}
