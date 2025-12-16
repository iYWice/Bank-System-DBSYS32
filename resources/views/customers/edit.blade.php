@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        {{-- Card Container for Modern Look --}}
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    {{-- Title with Icon and modern font weight --}}
                    <h2 class="card-title fw-bold text-center mb-4 text-warning-emphasis">
                        <i class="bi bi-pencil-square me-2"></i> Edit Customer Details
                    </h2>

                    {{-- Form with PUT method for updates --}}
                    <form action="{{ route('customers.update', $customer->customer_id) }}" method="POST">
                        @csrf
                        {{-- Required for update requests in Laravel --}}
                        @method('PUT')

                        {{-- Input Group 1: First Name (Pre-filled) --}}
                        <div class="mb-4">
                            <label for="firstName" class="form-label fw-semibold">First Name</label>
                            <input
                                type="text"
                                name="first_name"
                                id="firstName"
                                value="{{ $customer->first_name }}"
                                class="form-control form-control-lg"
                                required>
                        </div>

                        {{-- Input Group 2: Last Name (Pre-filled) --}}
                        <div class="mb-4">
                            <label for="lastName" class="form-label fw-semibold">Last Name</label>
                            <input
                                type="text"
                                name="last_name"
                                id="lastName"
                                value="{{ $customer->last_name }}"
                                class="form-control form-control-lg"
                                required>
                        </div>

                        {{-- Input Group 3: Balance (Pre-filled) --}}
                        <div class="mb-5">
                            <label for="balance" class="form-label fw-semibold">Current Balance</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">₱</span>
                                <input
                                    type="number"
                                    name="balance"
                                    id="balance"
                                    value="{{ $customer->balance }}"
                                    class="form-control"
                                    step="0.01"
                                    required
                                    aria-label="Current Balance">
                            </div>
                            <small class="form-text text-muted">The customer's current balance can be updated here.</small>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            {{-- Primary Button: Emphasized color for the Update action --}}
                            <button type="submit" class="btn btn-warning btn-lg text-dark flex-grow-1 flex-md-grow-0 me-md-2">
                                <i class="bi bi-save-fill me-1"></i> Update Customer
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