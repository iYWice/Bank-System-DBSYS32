@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header & Edit Button --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary-emphasis m-0">
            <i class="bi bi-person-badge me-2"></i> Customer Profile: {{ $customer->first_name }} {{ $customer->last_name }}
        </h2>
        <a href="{{ route('customers.edit', $customer->customer_id) }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="bi bi-pencil-square me-1"></i> Edit Customer
        </a>
    </div>

    <hr class="mb-4">

    {{-- 1. Key Metrics (KPIs) --}}
    <h5 class="fw-bold mb-3 text-secondary">Financial Snapshot</h5>
    <div class="row g-4 mb-5">

        {{-- KPI Card 1: Current Balance --}}
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-lg border-0 rounded-3 h-100 p-2">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-wallet display-6 me-3"></i>
                        <div>
                            <p class="card-title fw-normal opacity-75 mb-0">Current Balance</p>
                            <h4 class="card-text fw-bold">₱{{ number_format($customer->balance, 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI Card 2: Total Loans --}}
        <div class="col-md-4">
            <div class="card bg-info text-white shadow-lg border-0 rounded-3 h-100 p-2">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cash-stack display-6 me-3"></i>
                        <div>
                            <p class="card-title fw-normal opacity-75 mb-0">Active Loans</p>
                            <h4 class="card-text fw-bold">{{ $customer->loans->where('status', 'active')->count() }} / {{ $customer->loans->count() }} Total</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI Card 3: Total Paid --}}
        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-lg border-0 rounded-3 h-100 p-2">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-arrow-down-up display-6 me-3"></i>
                        <div>
                            <p class="card-title fw-normal opacity-75 mb-0">Total Repaid Amount</p>
                            <h4 class="card-text fw-bold">₱{{ number_format($totalPaid, 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Loans Table --}}
    <h4 class="fw-bold mb-3 text-primary">
        <i class="bi bi-clipboard-data me-1"></i> Loans
    </h4>
    <div class="card shadow-sm border-0 rounded-3 mb-5">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="text-uppercase text-muted small fw-bold">
                        <th class="text-center p-3" style="width: 10%;">ID</th>
                        <th class="text-end p-3" style="width: 25%;">Principal Amount</th>
                        <th class="text-end p-3" style="width: 25%;">Remaining Balance</th>
                        <th class="text-center p-3" style="width: 20%;">Status</th>
                        <th class="text-center p-3" style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customer->loans as $loan)
                    <tr>
                        <td class="text-center fw-semibold text-muted">L-{{ $loan->loan_id }}</td>
                        <td class="text-end">₱{{ number_format($loan->principal, 2) }}</td>
                        <td class="text-end fw-bold">
                            ₱{{ number_format($loan->remaining_balance, 2) }}
                        </td>
                        <td class="text-center">
                            @php
                            $statusClass = ['pending' => 'warning', 'active' => 'primary', 'completed' => 'success', 'rejected' => 'danger'][$loan->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }} py-2 px-3">
                                {{ ucfirst($loan->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('loans.index', ['loan_id' => $loan->loan_id]) }}" class="btn btn-sm btn-outline-secondary" title="View Loan Details">
                                <i class="bi bi-box-arrow-up-right"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted p-3">No loans currently associated with this customer.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- 3. Transaction History Table --}}
    <h4 class="fw-bold mb-3 text-secondary">
        <i class="bi bi-list-ol me-1"></i> Transaction History
    </h4>
    <div class="card shadow-sm border-0 rounded-3">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-primary">
                    <tr class="text-uppercase small fw-bold">
                        <th class="text-center p-3" style="width: 10%;">ID</th>
                        <th class="text-center p-3" style="width: 10%;">Loan ID</th>
                        <th class="text-center p-3" style="width: 25%;">Type</th>
                        <th class="text-end p-3" style="width: 25%;">Amount</th>
                        <th class="text-center p-3" style="width: 30%;">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customer->transactions as $t)
                    <tr>
                        <td class="text-center fw-semibold text-muted">#{{ $t->transaction_id }}</td>
                        <td class="text-center">{{ $t->loan_id ?? '-' }}</td>
                        <td class="text-center">
                            @php
                            $typeClass = ['deposit' => 'success', 'withdraw' => 'danger', 'payment' => 'warning', 'loan_issue' => 'info'][$t->type] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $typeClass }} py-2 px-3">
                                {{ ucfirst(str_replace('_', ' ', $t->type)) }}
                            </span>
                        </td>
                        <td class="text-end fw-bold">
                            @if (in_array($t->type, ['deposit', 'loan_issue']))
                            <span class="text-success">₱{{ number_format($t->amount, 2) }}</span>
                            @else
                            <span class="text-danger">₱{{ number_format($t->amount, 2) }}</span>
                            @endif
                        </td>
                        {{-- Displaying raw timestamp, as requested --}}
                        <td class="text-center small text-muted">
                            {{ $t->created_at ?? 'N/A' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted p-3">No transaction history found for this customer.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection