@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold text-dark mb-5">
        <i class="bi bi-speedometer2 me-2 text-info"></i> Financial Dashboard
    </h2>

    {{-- 1. Key Performance Indicators (KPIs) --}}
    <div class="row g-4 mb-5">

        {{-- KPI Card 1: Total Customers --}}
        <div class="col-sm-6 col-md-3">
            <div class="card bg-primary text-white shadow-lg border-0 rounded-4 h-100 lift-on-hover">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-people-fill display-5 mb-2"></i>
                    <h5 class="card-title fw-normal opacity-75">Total Customers</h5>
                    <h1 class="card-text fw-bold">{{ $total_customers }}</h1>
                </div>
            </div>
        </div>

        {{-- KPI Card 2: Total Loans --}}
        <div class="col-sm-6 col-md-3">
            <div class="card bg-success text-white shadow-lg border-0 rounded-4 h-100 lift-on-hover">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-bank display-5 mb-2"></i>
                    <h5 class="card-title fw-normal opacity-75">Total Loans</h5>
                    <h1 class="card-text fw-bold">{{ $total_loans }}</h1>
                </div>
            </div>
        </div>

        {{-- KPI Card 3: Bank Balance --}}
        <div class="col-sm-6 col-md-3">
            <div class="card bg-info text-white shadow-lg border-0 rounded-4 h-100 lift-on-hover">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-wallet2 display-5 mb-2"></i>
                    <h5 class="card-title fw-normal opacity-75">Bank Balance</h5>
                    <h1 class="card-text fw-bold">₱{{ number_format($total_bank_balance, 2) }}</h1>
                </div>
            </div>
        </div>

        {{-- KPI Card 4: Total Transactions --}}
        <div class="col-sm-6 col-md-3">
            <div class="card bg-secondary text-white shadow-lg border-0 rounded-4 h-100 lift-on-hover">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-activity display-5 mb-2"></i>
                    <h5 class="card-title fw-normal opacity-75">Total Transactions</h5>
                    <h1 class="card-text fw-bold">{{ $total_transactions }}</h1>
                </div>
            </div>
        </div>

    </div>

    {{-- 2. Recent Transactions --}}
    <div class="row mb-5">
        <div class="col-12">
            <h4 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-1 text-secondary"></i> Recent Transactions
            </h4>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-uppercase text-muted small fw-bold">
                                <th class="p-3" style="width: 10%;">ID</th>
                                <th class="p-3">Customer</th>
                                <th class="p-3" style="width: 15%;">Type</th>
                                <th class="text-end p-3" style="width: 20%;">Amount</th>
                                <!-- <th class="text-center p-3" style="width: 20%;">Creation Timestamp</th> {{-- Renamed column --}} -->
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recent_transactions as $t)
                            <tr>
                                <td><span class="text-muted fw-semibold">#{{ $t->transaction_id }}</span></td>
                                <td>
                                    <i class="bi bi-person-circle me-1 text-primary"></i>
                                    {{ $t->customer->first_name ?? 'N/A' }} {{ $t->customer->last_name ?? '' }}
                                </td>
                                <td>
                                    @php
                                    $typeClass = ['deposit' => 'success', 'withdraw' => 'danger', 'payment' => 'warning', 'loan_issue' => 'info'][$t->type] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $typeClass }}">{{ ucfirst(str_replace('_', ' ', $t->type)) }}</span>
                                </td>
                                <td class="text-end fw-bold">
                                    ₱{{ number_format($t->amount, 2) }}
                                </td>
                                <!-- <td class="text-center text-muted small">
                                    {{-- DISPLAY RAW TIMESTAMP (or N/A if NULL) --}}
                                    {{ $t->created_at ?? 'N/A' }}
                                </td> -->
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-4">
                                    No recent transactions to display.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    {{-- 3. Customer Transaction History Search --}}
    <div class="row">
        <div class="col-12">
            <h4 class="fw-bold mb-3">
                <i class="bi bi-list-columns-reverse me-1 text-primary"></i> Customer History
            </h4>

            <div class="card shadow-sm border-0 rounded-3 p-4">
                <form method="GET" action="{{ route('dashboard') }}" class="mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-lg-4">
                            <label for="customerSelectHistory" class="form-label fw-semibold">Select Customer</label>
                            <select name="customer_id" id="customerSelectHistory" class="form-select form-select-lg" onchange="this.form.submit()">
                                <option value="">-- Select Customer History --</option>
                                @foreach ($customers as $customer)
                                <option value="{{ $customer->customer_id }}"
                                    {{ request('customer_id') == $customer->customer_id ? 'selected' : '' }}>
                                    {{ $customer->first_name }} {{ $customer->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                {{-- TRANSACTION HISTORY TABLE (Conditional) --}}
                @if (request('customer_id'))
                <h5 class="fw-bold mt-4 mb-3">
                    Transaction History for: {{ $selectedCustomer->first_name ?? '' }} {{ $selectedCustomer->last_name ?? '' }}
                </h5>

                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-primary text-center">
                            <tr>
                                <th class="p-3">ID</th>
                                <th class="p-3">Loan ID</th>
                                <th class="p-3">Type</th>
                                <th class="text-end p-3">Amount</th>
                                <!-- <th class="text-center p-3">Timestamp</th> {{-- Renamed column --}} -->
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($transactions as $transaction)
                            <tr class="text-center">
                                <td><span class="text-muted fw-semibold">#{{ $transaction->transaction_id }}</span></td>
                                <td>{{ $transaction->loan_id ? $transaction->loan_id : '-' }}</td>
                                <td>
                                    @php
                                    $typeClass = ['deposit' => 'success', 'withdraw' => 'danger', 'payment' => 'warning', 'loan_issue' => 'info'][$transaction->type] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $typeClass }}">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span>
                                </td>
                                <td class="text-end fw-bold">₱{{ number_format($transaction->amount, 2) }}</td>
                                <!-- <td class="text-center small">
                                    {{-- DISPLAY RAW TIMESTAMP (or N/A if NULL) --}}
                                    {{ $transaction->created_at ?? 'N/A' }}
                                </td> -->
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-3">
                                    No transactions found for this customer.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom style for the subtle lift effect on KPI cards */
    .lift-on-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .lift-on-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2) !important;
    }
</style>
@endsection