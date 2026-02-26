<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index() { return view('customers.index', ['items' => Customer::orderBy('name')->paginate(20)]); }
    public function create() { return view('customers.form', ['item' => new Customer()]); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:250', 'cnpj_cpf' => 'nullable|max:18',
            'email' => 'nullable|max:320', 'phone' => 'nullable|max:40',
            'address' => 'nullable|max:250', 'city' => 'nullable|max:120',
            'state' => 'nullable|max:2', 'notes' => 'nullable',
        ]);
        Customer::create($data);
        return redirect()->route('customers.index')->with('success', 'Cliente criado com sucesso.');
    }

    public function edit(Customer $customer) { return view('customers.form', ['item' => $customer]); }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => 'required|max:250', 'cnpj_cpf' => 'nullable|max:18',
            'email' => 'nullable|max:320', 'phone' => 'nullable|max:40',
            'address' => 'nullable|max:250', 'city' => 'nullable|max:120',
            'state' => 'nullable|max:2', 'notes' => 'nullable',
        ]);
        $customer->update($data);
        return redirect()->route('customers.index')->with('success', 'Cliente atualizado.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Cliente excluído.');
    }
}
