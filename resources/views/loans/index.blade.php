@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header and Add Loan Button --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-success-emphasis m-0">
            <i class="bi bi-bank me-2"></i> Loan Management
        </h2>

        <a href="{{ route('loans.create') }}" class="btn btn-success btn-lg shadow-sm">
            <i class="bi bi-cash-stack me-1"></i> Initiate New Loan
        </a>
    </div>

    {{-- Global Error/Success Message --}}
    @if (session('error'))
    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif
    @if (session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    {{-- Card wraps the table for modern look --}}
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-0">

            {{-- Responsive Table Wrapper --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-uppercase text-muted small fw-bold">
                            <th class="text-center p-3" style="width: 5%;">ID</th>
                            <th class="p-3">Customer</th>
                            <th class="text-end p-3" style="width: 12%;">Principal</th>
                            <th class="text-end p-3" style="width: 8%;">Rate</th>
                            <th class="text-end p-3" style="width: 12%;">Total Due</th>
                            <th class="text-end p-3" style="width: 12%;">Remaining</th>
                            <th class="text-center p-3" style="width: 8%;">Status</th>
                            <th class="text-center p-3" style="width: 15%;">Actions</th>
                            <th class="text-center p-3" style="width: 8%;">Payment</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($loans as $loan)
                        <tr>
                            {{-- ID --}}
                            <td class="text-center fw-semibold text-muted">{{ $loan->loan_id }}</td>

                            {{-- Customer Name --}}
                            <td>
                                <i class="bi bi-person-circle me-1 text-primary"></i>
                                {{ $loan->customer->first_name ?? 'N/A' }} {{ $loan->customer->last_name ?? '' }}
                            </td>

                            {{-- Principal --}}
                            <td class="text-end text-success fw-bold">₱{{ number_format($loan->principal, 2) }}</td>

                            {{-- Interest Rate --}}
                            <td class="text-end text-muted">{{ $loan->interest_rate }}%</td>

                            {{-- Total Due --}}
                            <td class="text-end fw-bold">
                                ₱{{ number_format($loan->principal + ($loan->principal * $loan->interest_rate / 100), 2) }}
                            </td>

                            {{-- Remaining Balance --}}
                            <td class="text-end fw-bold">
                                {{-- Apply danger/success color based on completion status if needed --}}
                                ₱{{ number_format($loan->remaining_balance, 2) }}
                            </td>

                            {{-- Status Badge (Key Modern Feature) --}}
                            <td class="text-center">
                                @php
                                $statusClass = [
                                'pending' => 'warning',
                                'active' => 'primary',
                                'completed' => 'success',
                                'rejected' => 'danger'
                                ][$loan->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusClass }} py-2 px-3">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            </td>

                            {{-- Admin Actions (Approve/Delete) --}}
                            <td class="text-center">
                                {{-- APPROVE BUTTON --}}
                                @if ($loan->status === 'pending')
                                <form action="{{ route('loans.approve') }}" method="POST" class="d-inline-block me-1">
                                    @csrf
                                    <input type="hidden" name="loan_id" value="{{ $loan->loan_id }}">
                                    <button class="btn btn-sm btn-primary" title="Approve Loan">
                                        <i class="bi bi-check-circle-fill"></i> Approve
                                    </button>
                                </form>
                                @endif

                                {{-- DELETE BUTTON --}}
                                <form action="{{ route('loans.destroy', $loan->loan_id) }}"
                                    method="POST" class="d-inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('WARNING: Are you sure you want to delete Loan ID {{ $loan->loan_id }}?')" class="btn btn-sm btn-outline-danger" title="Delete Loan">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>

                            {{-- Payment Button --}}
                            <td class="text-center">
                                @if ($loan->status === 'active')
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#payModal{{ $loan->loan_id }}" title="Make a Payment">
                                    <i class="bi bi-coin"></i> Pay
                                </button>
                                @endif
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
{{-- MODAL DEFINITION --}}
{{-- -------------------------------------------------------------------------------- --}}

@foreach ($loans as $loan)
{{-- PAYMENT MODAL --}}
<div class="modal fade" id="payModal{{ $loan->loan_id }}" tabindex="-1" aria-labelledby="payModalLabel{{ $loan->loan_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('loans.pay', $loan->loan_id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="payModalLabel{{ $loan->loan_id }}">
                        <i class="bi bi-coin me-2"></i> Loan Payment for Loan #{{ $loan->loan_id }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">
                        <span class="fw-bold">Remaining Balance:</span> ₱{{ number_format($loan->remaining_balance, 2) }}
                    </p>
                    <div class="mb-3">
                        <label for="payAmount{{ $loan->loan_id }}" class="form-label">Payment Amount (₱)</label>
                        <input
                            type="number"
                            min="0.01"
                            step="0.01"
                            name="amount"
                            id="payAmount{{ $loan->loan_id }}"
                            class="form-control form-control-lg"
                            placeholder="Enter payment amount"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark">Process Payment</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection