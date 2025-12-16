<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function index()
    {
        return view('banks.index', [
            'banks' => Bank::all()
        ]);
    }

    public function create()
    {
        return view('banks.create');
    }

    public function store(Request $request)
    {
        Bank::create([
            'name'           => $request->name,
            'balance'        => $request->balance,
            'total_loans'    => 0,
            'total_interest' => 0,
        ]);

        return redirect()->route('banks.index')->with('success', 'Bank Created');
    }

    public function edit($id)
    {
        return view('banks.edit', [
            'bank' => Bank::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $bank = Bank::findOrFail($id);

        $bank->update([
            'name'    => $request->name,
            'balance' => $request->balance,
        ]);

        return redirect()->route('banks.index')->with('success', 'Bank Updated');
    }

    public function destroy($id)
    {
        Bank::findOrFail($id)->delete();
        return redirect()->route('banks.index')->with('success', 'Bank Deleted');
    }
}
