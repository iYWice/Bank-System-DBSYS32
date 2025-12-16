@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold text-info-emphasis mb-4">
        <i class="bi bi-journal-text me-2"></i> All Transactions Log
    </h2>

    {{-- Transaction Table Card --}}
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-0">

            {{-- Responsive Table Wrapper --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-uppercase text-muted small fw-bold">
                            <th class="p-3" style="width: 8%;">ID</th>
                            <th class="p-3" style="width: 25%;">Customer</th>
                            <th class="text-center p-3" style="width: 10%;">Loan ID</th>
                            <th class="text-center p-3" style="width: 15%;">Type</th>
                            <th class="text-end p-3" style="width: 20%;">Amount</th>
                            <!-- <th class="text-center p-3" style="width: 22%;">Timestamp</th> -->
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                        <tr>
                            {{-- ID --}}
                            <td class="text-center fw-semibold text-muted">#{{ $transaction->transaction_id }}</td>

                            {{-- Customer Name --}}
                            <td>
                                <i class="bi bi-person-circle me-1 text-primary"></i>
                                {{ $transaction->customer->first_name ?? 'N/A' }} {{ $transaction->customer->last_name ?? '' }}
                            </td>

                            {{-- Loan ID --}}
                            <td class="text-center">
                                @if ($transaction->loan_id)
                                <span class="badge bg-secondary">L-{{ $transaction->loan_id }}</span>
                                @else
                                <span class="text-muted">–</span>
                                @endif
                            </td>

                            {{-- Type Badge (Key Modern Feature) --}}
                            <td class="text-center">
                                @php
                                $typeClass = [
                                'deposit' => 'success',
                                'withdraw' => 'danger',
                                'payment' => 'warning',
                                'loan_issue' => 'info'
                                ][$transaction->type] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $typeClass }} py-2 px-3">
                                    {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                </span>
                            </td>

                            {{-- Amount --}}
                            <td class="text-end fw-bold">
                                {{-- Apply dynamic color based on type --}}
                                @if (in_array($transaction->type, ['deposit', 'loan_issue']))
                                <span class="text-success">₱{{ number_format($transaction->amount, 2) }}</span>
                                @else
                                <span class="text-danger">₱{{ number_format($transaction->amount, 2) }}</span>
                                @endif
                            </td>

                            <!-- {{-- Timestamp (Raw value since date functions are excluded) --}}
                            <td class="text-center small text-muted">
                                {{ $transaction->created_at ?? 'N/A' }}
                            </td> -->
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted p-4">
                                No transactions found in the system log.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection