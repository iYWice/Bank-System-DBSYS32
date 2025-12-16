<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Customer;
use App\Models\Bank;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('customer')->get();
        return view('loans.index', [
            'loans'     => Loan::all(),
            'customers' => Customer::all(),
            'banks'     => Bank::all()
        ]);
    }

    public function create()
    {
        return view('loans.create', [
            'customers' => Customer::all(),
            'banks'     => Bank::all()
        ]);
    }

    public function store(Request $request)
    {
        $principal = $request->principal;
        $rate = $request->interest_rate;

        // Calculate total loan amount immediately
        $total = $principal + ($principal * ($rate / 100));

        Loan::create([
            'customer_id'        => $request->customer_id,
            'principal'          => $principal,
            'interest_rate'      => $rate,
            'remaining_balance'  => $total,
            'status'             => 'pending'
        ]);

        return redirect()->route('loans.index')->with('success', 'Loan Created');
    }

    public function approveLoan(Request $request)
    {
        $loan = Loan::findOrFail($request->loan_id);
        $customer = Customer::findOrFail($loan->customer_id);
        $bank = Bank::first();

        // Your confirmed Loan Logic (3A)
        $customer->balance += $loan->principal;
        $customer->save();

        $bank->balance -= $loan->principal;
        $bank->total_loans += $loan->principal;
        $bank->save();

        $loan->status = 'active';
        $loan->save();

        return back()->with('success', 'Loan Approved');
    }

    public function destroy($id)
    {
        $loan = Loan::findOrFail($id);

        // Prevent deleting loans with transactions
        if ($loan->transactions()->count() > 0) {
            return back()->with('error', 'Cannot delete loan because it has related transactions.');
        }

        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Loan deleted successfully.');
    }
}
