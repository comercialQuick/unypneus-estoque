<?php
namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function index() { return view('carriers.index', ['items' => Carrier::orderBy('legal_name')->paginate(20)]); }
    public function create() { return view('carriers.form', ['item' => new Carrier()]); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'legal_name' => 'required|max:250', 'trade_name' => 'nullable|max:250',
            'cnpj' => 'nullable|max:18', 'ie' => 'nullable|max:30',
            'address' => 'nullable|max:250', 'city' => 'nullable|max:120', 'uf' => 'nullable|max:2',
        ]);
        Carrier::create($data);
        return redirect()->route('carriers.index')->with('success', 'Transportadora criada com sucesso.');
    }

    public function edit(Carrier $carrier) { return view('carriers.form', ['item' => $carrier]); }

    public function update(Request $request, Carrier $carrier)
    {
        $data = $request->validate([
            'legal_name' => 'required|max:250', 'trade_name' => 'nullable|max:250',
            'cnpj' => 'nullable|max:18', 'ie' => 'nullable|max:30',
            'address' => 'nullable|max:250', 'city' => 'nullable|max:120', 'uf' => 'nullable|max:2',
        ]);
        $carrier->update($data);
        return redirect()->route('carriers.index')->with('success', 'Transportadora atualizada.');
    }

    public function destroy(Carrier $carrier)
    {
        $carrier->delete();
        return redirect()->route('carriers.index')->with('success', 'Transportadora excluída.');
    }
}
