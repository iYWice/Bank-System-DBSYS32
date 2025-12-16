@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        {{-- Card Container for Modern Look --}}
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    {{-- Title with Icon and modern font weight --}}
                    <h2 class="card-title fw-bold text-center mb-4 text-primary-emphasis">
                        <i class="bi bi-person-plus-fill me-2"></i> Add New Customer
                    </h2>

                    <form action="{{ route('customers.store') }}" method="POST">
                        @csrf

                        {{-- Input Group 1: First Name --}}
                        <div class="mb-4">
                            <label for="firstName" class="form-label fw-semibold">First Name</label>
                            {{-- Increased padding for modern feel --}}
                            <input type="text" name="first_name" id="firstName" class="form-control form-control-lg" required>
                        </div>

                        {{-- Input Group 2: Last Name --}}
                        <div class="mb-4">
                            <label for="lastName" class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="last_name" id="lastName" class="form-control form-control-lg" required>
                        </div>

                        {{-- Input Group 3: Initial Balance --}}
                        <div class="mb-5">
                            <label for="balance" class="form-label fw-semibold">Initial Balance</label>
                            <div class="input-group input-group-lg">
                                {{-- Currency symbol as a subtle adornment --}}
                                <span class="input-group-text">$</span>
                                <input type="number" name="balance" id="balance" step="0.01" class="form-control" required aria-label="Initial Balance">
                            </div>
                            <small class="form-text text-muted">Enter a positive initial balance (e.g., 100.00).</small>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            {{-- Primary Button: Larger, full-width on mobile, strong color --}}
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1 flex-md-grow-0 me-md-2">
                                <i class="bi bi-floppy-fill me-1"></i> Save Customer
                            </button>
                            {{-- Secondary Button: Lighter, outline style --}}
                            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-lg flex-grow-1 flex-md-grow-0">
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