@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        {{-- Card Container for Modern Look --}}
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    {{-- Title with Icon and modern font weight --}}
                    <h2 class="card-title fw-bold text-center mb-4 text-success-emphasis">
                        <i class="bi bi-cash-stack me-2"></i> Initiate New Loan
                    </h2>

                    <form action="{{ route('loans.store') }}" method="POST">
                        @csrf

                        {{-- 1. Select Customer (Use form-select-lg for modern appearance) --}}
                        <div class="mb-4">
                            <label for="customerSelect" class="form-label fw-semibold">Select Customer</label>
                            <select name="customer_id" id="customerSelect" class="form-select form-select-lg" required>
                                <option value="" disabled selected>Choose a customer...</option>
                                @foreach ($customers as $c)
                                <option value="{{ $c->customer_id }}">
                                    {{ $c->first_name }} {{ $c->last_name }} (ID: {{ $c->customer_id }})
                                </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Select the customer who will receive the loan.</small>
                        </div>

                        {{-- 2. Principal Amount Input Group --}}
                        <div class="mb-4">
                            <label for="principal" class="form-label fw-semibold">Principal Amount</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                <input
                                    type="number"
                                    name="principal"
                                    id="principal"
                                    min="0.01"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Enter loan amount"
                                    required>
                            </div>
                        </div>

                        {{-- 3. Interest Rate Input Group --}}
                        <div class="mb-5">
                            <label for="interestRate" class="form-label fw-semibold">Interest Rate (%)</label>
                            <div class="input-group input-group-lg">
                                <input
                                    type="number"
                                    name="interest_rate"
                                    id="interestRate"
                                    min="0"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="e.g., 5.5"
                                    required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="form-text text-muted">The annual interest rate (e.g., 5.5 for 5.5%).</small>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            {{-- Primary Button: Green for Loan/Success action --}}
                            <button type="submit" class="btn btn-success btn-lg flex-grow-1 flex-md-grow-0 me-md-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Issue Loan
                            </button>
                            {{-- Secondary Button: Outline style --}}
                            <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary btn-lg flex-grow-1 flex-md-grow-0">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection