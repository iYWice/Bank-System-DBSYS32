<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index', [
            'customers' => Customer::all()
        ]);
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        Customer::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'balance'    => $request->balance,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer Added');
    }

    public function edit($id)
    {
        return view('customers.edit', [
            'customer' => Customer::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $customer->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'balance'    => $request->balance,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer Updated');
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();
        return redirect()->route('customers.index')->with('success', 'Customer Deleted');
    }

    public function show(Customer $customer)
    {
        $customer->load(['loans.transactions', 'transactions']);

        $totalPaid = $customer->transactions()
            ->where('type', 'payment')
            ->sum('amount');

        return view('customers.show', compact('customer', 'totalPaid'));
    }
}
