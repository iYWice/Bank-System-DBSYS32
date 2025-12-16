<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Loan;
use App\Models\Bank;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $total_customers = Customer::count();
        $total_loans = Loan::count();
        $total_transactions = Transaction::count();
        $total_bank_balance = Bank::sum('balance');

        // Load customer for recent transactions
        $recent_transactions = Transaction::with('customer')
            ->latest('transaction_id')
            ->take(5)
            ->get();

        $customers = Customer::orderBy('last_name')->get();

        $transactions = collect();
        $selectedCustomer = null;

        if ($request->filled('customer_id')) {
            $selectedCustomer = Customer::find($request->customer_id);

            $transactions = Transaction::where('customer_id', $request->customer_id)
                ->get();
        }

        // 1️⃣ Transactions by Type (COUNT)
        $transactionsByType = Transaction::select(
            'type',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('type')
            ->get();

        // 2️⃣ Loan Status Distribution
        $loansByStatus = Loan::select(
            'status',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('status')
            ->get();

        // 3️⃣ Total Amount per Transaction Type
        $amountByType = Transaction::select(
            'type',
            DB::raw('SUM(amount) as total')
        )
            ->groupBy('type')
            ->get();

        // 4️⃣ Top Customers by Loan Amount
        $topCustomers = Loan::select(
            'customer_id',
            DB::raw('SUM(principal) as total')
        )
            ->groupBy('customer_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();
        return view('dashboard', compact(
            'total_customers',
            'total_loans',
            'total_transactions',
            'total_bank_balance',
            'recent_transactions',
            'customers',
            'transactions',
            'selectedCustomer',
            'transactionsByType',
            'loansByStatus',
            'amountByType',
            'topCustomers'
        ));
    }
}
