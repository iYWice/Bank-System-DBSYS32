@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        {{-- Title --}}
        <h2 class="fw-bold text-primary-emphasis m-0">
            <i class="bi bi-people-fill me-2"></i> All Customers
        </h2>

        {{-- Add Customer Button --}}
        <a href="{{ route('customers.create') }}" class="btn btn-success btn-lg shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Add New Customer
        </a>
    </div>

    {{-- Card wraps the table for a modern, contained look --}}
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-0">

            {{-- Responsive Table Wrapper --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-uppercase text-muted small fw-bold">
                            <th class="text-center p-3" style="width: 5%;">ID</th>
                            <th class="p-3">Customer Name</th>
                            <th class="text-end p-3" style="width: 15%;">Current Balance</th>
                            <th class="text-center p-3" style="width: 20%;">Actions</th>
                            <th class="text-center p-3" style="width: 20%;">Financial Transactions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($customers as $customer)
                        <tr>
                            {{-- ID --}}
                            <td class="text-center fw-semibold text-muted">{{ $customer->customer_id }}</td>

                            {{-- Name --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-circle fs-3 me-2 text-primary"></i>
                                    <div>
                                        <div class="fw-bold">{{ $customer->first_name }} {{ $customer->last_name }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Balance --}}
                            <td class="text-end fw-bold">
                                {{-- Apply dynamic color based on balance if needed, e.g., text-success or text-danger --}}
                                <span class="text-success">₱{{ number_format($customer->balance, 2) }}</span>
                            </td>

                            {{-- Actions (View, Edit, Delete) --}}
                            <td class="text-center">
                                <a href="{{ route('customers.show', $customer->customer_id) }}" class="btn btn-sm btn-outline-info me-1" title="View Details">
                                    <i class="bi bi-eye"></i> <span class="d-none d-lg-inline">View</span>
                                </a>
                                <a href="{{ route('customers.edit', $customer->customer_id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit Customer">
                                    <i class="bi bi-pencil"></i> <span class="d-none d-lg-inline">Edit</span>
                                </a>

                                <form action="{{ route('customers.destroy', $customer->customer_id) }}"
                                    method="POST" class="d-inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete {{ $customer->first_name }} {{ $customer->last_name }}?')" class="btn btn-sm btn-outline-danger" title="Delete Customer">
                                        <i class="bi bi-trash"></i> <span class="d-none d-lg-inline">Delete</span>
                                    </button>
                                </form>
                            </td>

                            {{-- Financial Transactions (Deposit, Withdraw) --}}
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm me-1" data-bs-toggle="modal"
                                    data-bs-target="#depositModal{{ $customer->customer_id }}" title="Deposit Funds">
                                    <i class="bi bi-arrow-up-circle"></i> Deposit
                                </button>

                                <button class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#withdrawModal{{ $customer->customer_id }}" title="Withdraw Funds">
                                    <i class="bi bi-arrow-down-circle"></i> Withdraw
                                </button>
                            </td>
                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- -------------------------------------------------------------------------------- --}}
{{-- MODAL DEFINITIONS (Move outside of the loop for cleaner code, but keep the logic) --}}
{{-- -------------------------------------------------------------------------------- --}}

@foreach ($customers as $customer)
<div class="modal fade" id="depositModal{{ $customer->customer_id }}" tabindex="-1" aria-labelledby="depositModalLabel{{ $customer->customer_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('customers.deposit', $customer->customer_id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="depositModalLabel{{ $customer->customer_id }}">
                        <i class="bi bi-arrow-up-circle me-2"></i> Deposit to {{ $customer->first_name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="depositAmount{{ $customer->customer_id }}" class="form-label">Amount (₱)</label>
                        <input
                            type="number"
                            min="1"
                            step="0.01"
                            name="amount"
                            id="depositAmount{{ $customer->customer_id }}"
                            class="form-control form-control-lg"
                            placeholder="e.g., 500.00"
                            required>
                    </div>
                    <small class="text-muted">Current Balance: <span class="fw-bold">₱{{ number_format($customer->balance, 2) }}</span></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Confirm Deposit</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="withdrawModal{{ $customer->customer_id }}" tabindex="-1" aria-labelledby="withdrawModalLabel{{ $customer->customer_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('customers.withdraw', $customer->customer_id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title" id="withdrawModalLabel{{ $customer->customer_id }}">
                        <i class="bi bi-arrow-down-circle me-2"></i> Withdraw from {{ $customer->first_name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="withdrawAmount{{ $customer->customer_id }}" class="form-label">Amount (₱)</label>
                        <input
                            type="number"
                            min="1"
                            step="0.01"
                            name="amount"
                            id="withdrawAmount{{ $customer->customer_id }}"
                            class="form-control form-control-lg"
                            placeholder="e.g., 250.00"
                            required>
                    </div>
                    <small class="text-muted">Current Balance: <span class="fw-bold">₱{{ number_format($customer->balance, 2) }}</span></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-secondary">Confirm Withdraw</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection