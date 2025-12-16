@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold text-success-emphasis mb-4">
        <i class="bi bi-building-fill-check me-2"></i> Bank Entity Management
    </h2>

    {{-- Uncomment and update the 'Add Bank' button if creation is enabled --}}
    {{-- <a href="{{ route('banks.create') }}" class="btn btn-success mb-3 shadow-sm">
    <i class="bi bi-plus-circle-fill me-1"></i> Add New Bank
    </a> --}}

    {{-- Card wraps the table for modern look --}}
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-0">

            {{-- Responsive Table Wrapper --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-uppercase text-muted small fw-bold">
                            <th class="text-center p-3" style="width: 5%;">ID</th>
                            <th class="p-3" style="width: 25%;">Bank Name</th>
                            <th class="text-end p-3" style="width: 18%;">Current Balance</th>
                            <th class="text-end p-3" style="width: 18%;">Total Loans Issued</th>
                            <th class="text-end p-3" style="width: 18%;">Total Interest Earned</th>
                            <th class="text-center p-3" style="width: 16%;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($banks as $bank)
                        <tr>
                            {{-- ID --}}
                            <td class="text-center fw-semibold text-muted">{{ $bank->bank_id }}</td>

                            {{-- Name --}}
                            <td>
                                <i class="bi bi-bank me-1 text-info"></i>
                                <span class="fw-bold">{{ $bank->name }}</span>
                            </td>

                            {{-- Balance --}}
                            <td class="text-end text-success fw-bold">
                                ₱{{ number_format($bank->balance, 2) }}
                            </td>

                            {{-- Total Loans --}}
                            <td class="text-end text-primary">
                                ₱{{ number_format($bank->total_loans, 2) }}
                            </td>

                            {{-- Total Interest --}}
                            <td class="text-end text-info">
                                ₱{{ number_format($bank->total_interest, 2) }}
                            </td>

                            {{-- Actions --}}
                            <td class="text-center">
                                {{-- EDIT BUTTON --}}
                                <a href="{{ route('banks.edit', $bank->bank_id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit Bank Details">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                {{-- DELETE BUTTON --}}
                                <form action="{{ route('banks.destroy', $bank->bank_id) }}" method="POST" style="display:inline-block;">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('WARNING: Delete bank {{ $bank->name }}? This action is irreversible.')" class="btn btn-sm btn-outline-danger" title="Delete Bank">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted p-4">
                                No banks or financial entities defined in the system.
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