@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        {{-- Card Container for Modern Look --}}
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    {{-- Title with Icon and current bank name --}}
                    <h2 class="card-title fw-bold text-center mb-4 text-info-emphasis">
                        <i class="bi bi-pencil-square me-2"></i> Edit Bank: {{ $bank->name }}
                    </h2>
                    <p class="text-muted text-center mb-4">
                        Update the administrative and financial details for this bank entity (ID: {{ $bank->bank_id }}).
                    </p>

                    <form action="{{ route('banks.update', $bank->bank_id) }}" method="POST">
                        @csrf @method('PUT')

                        {{-- 1. Bank Name --}}
                        <div class="mb-4">
                            <label for="bankName" class="form-label fw-semibold">Bank Name</label>
                            <input
                                type="text"
                                name="name"
                                id="bankName"
                                value="{{ old('name', $bank->name) }}"
                                class="form-control form-control-lg"
                                placeholder="Enter bank name"
                                required>
                        </div>

                        {{-- 2. Current Balance (Input Group with Currency) --}}
                        <div class="mb-5">
                            <label for="balance" class="form-label fw-semibold">Balance</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">₱<i class="bi bi-currency-dollar"></i></span>
                                <input
                                    type="number"
                                    name="balance"
                                    id="balance"
                                    value="{{ old('balance', $bank->balance) }}"
                                    class="form-control"
                                    step="0.01"
                                    placeholder="Enter current balance"
                                    required>
                            </div>
                            <small class="form-text text-muted">Note: Updating this value directly adjusts the current primary balance.</small>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            {{-- Primary Button: Info/Primary for Update action --}}
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1 flex-md-grow-0 me-md-2">
                                <i class="bi bi-save me-1"></i> Update Bank
                            </button>
                            {{-- Secondary Button: Outline style --}}
                            <a href="{{ route('banks.index') }}" class="btn btn-outline-secondary btn-lg flex-grow-1 flex-md-grow-0">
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