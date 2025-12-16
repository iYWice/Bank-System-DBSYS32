<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Bank;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{

    public function index()
    {
        $transactions = Transaction::with(['customer', 'loan'])
            ->orderBy('transaction_id', 'desc')
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'customers' => Customer::all(),
            'loans' => Loan::all()
        ]);
    }

    // ✔ DEPOSIT
    public function deposit(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01'
        ]);

        $amount = round($request->amount, 2);
        $customer = Customer::findOrFail($id);

        DB::transaction(function () use ($customer, $amount) {
            $customer->balance += $amount;
            $customer->save();

            Transaction::create([
                'customer_id' => $customer->customer_id,
                'type'        => 'deposit',
                'amount'      => $amount
            ]);
        });

        return back()->with('success', 'Deposit Successful');
    }

    // ✔ WITHDRAW
    public function withdraw(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01'
        ]);

        $amount = round($request->amount, 2);
        $customer = Customer::findOrFail($id);

        if ($customer->balance < $amount) {
            return back()->with('error', 'Insufficient customer balance.');
        }

        DB::transaction(function () use ($customer, $amount) {
            $customer->balance -= $amount;
            $customer->save();

            Transaction::create([
                'customer_id' => $customer->customer_id,
                'type'        => 'withdraw',
                'amount'      => $amount
            ]);
        });

        return back()->with('success', 'Withdrawal Successful');
    }

    // ✔ LOAN PAYMENT
    public function loanPayment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01'
        ]);

        $amount = round($request->amount, 2);

        $loan = Loan::findOrFail($id);
        $customer = Customer::findOrFail($loan->customer_id);
        $bank = Bank::first();
        if (! $bank) {
            return back()->with('error', 'Bank configuration missing.');
        }

        // Prevent overdraft
        if ($customer->balance < $amount) {
            return back()->with('error', 'Insufficient customer balance.');
        }

        DB::transaction(function () use ($loan, $customer, $bank, $amount) {
            $customer->balance -= $amount;
            $customer->save();

            $loan->remaining_balance -= $amount;
            if ($loan->remaining_balance <= 0) {
                $loan->status = 'paid';
                $loan->remaining_balance = 0;
            }
            $loan->save();

            $bank->balance += $amount;
            // TODO: Only add interest portion to `total_interest` when an interest calculation/schedule is implemented.
            $bank->save();

            Transaction::create([
                'customer_id' => $customer->customer_id,
                'loan_id'     => $loan->loan_id,
                'type'        => 'loan-payment',
                'amount'      => $amount
            ]);
        });

        return back()->with('success', 'Loan Payment Successful');
    }
}
