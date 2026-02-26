<?php
namespace App\Http\Controllers;

use App\Models\{Tire, Manufacturer};
use Illuminate\Http\Request;

class TireController extends Controller
{
    public function index()
    {
        $items = Tire::with('manufacturer')->orderBy('brand')->orderBy('model')->paginate(20);
        return view('tires.index', compact('items'));
    }

    public function create()
    {
        $manufacturers = Manufacturer::orderBy('name')->get();
        return view('tires.form', ['item' => new Tire(), 'manufacturers' => $manufacturers]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand' => 'required|max:120', 'model' => 'required|max:120',
            'manufacturer_id' => 'nullable|exists:manufacturers,id',
            'width_mm' => 'nullable|integer', 'aspect_ratio' => 'nullable|integer',
            'rim_inch' => 'nullable|max:10', 'ply_rating' => 'nullable|max:50',
            'load_index' => 'nullable|max:20', 'speed_index' => 'nullable|max:10',
            'tread_type' => 'nullable|max:60', 'segment' => 'nullable|max:60', 'ean' => 'nullable|max:14',
        ]);
        Tire::create($data);
        return redirect()->route('tires.index')->with('success', 'Pneu cadastrado com sucesso.');
    }

    public function edit(Tire $tire)
    {
        $manufacturers = Manufacturer::orderBy('name')->get();
        return view('tires.form', ['item' => $tire, 'manufacturers' => $manufacturers]);
    }

    public function update(Request $request, Tire $tire)
    {
        $data = $request->validate([
            'brand' => 'required|max:120', 'model' => 'required|max:120',
            'manufacturer_id' => 'nullable|exists:manufacturers,id',
            'width_mm' => 'nullable|integer', 'aspect_ratio' => 'nullable|integer',
            'rim_inch' => 'nullable|max:10', 'ply_rating' => 'nullable|max:50',
            'load_index' => 'nullable|max:20', 'speed_index' => 'nullable|max:10',
            'tread_type' => 'nullable|max:60', 'segment' => 'nullable|max:60', 'ean' => 'nullable|max:14',
        ]);
        $tire->update($data);
        return redirect()->route('tires.index')->with('success', 'Pneu atualizado.');
    }

    public function destroy(Tire $tire)
    {
        $tire->delete();
        return redirect()->route('tires.index')->with('success', 'Pneu excluído.');
    }
}
