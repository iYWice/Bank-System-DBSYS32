@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">Add Bank</h2>

    <form action="{{ route('banks.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Starting Balance</label>
            <input type="number" name="balance" step="0.01" class="form-control" required>
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('banks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

</div>
@endsection