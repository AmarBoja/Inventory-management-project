@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>📦 Cakto Pajisje Stafit</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('assignments.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label for="staff_id" class="form-label">Zgjedh Stafin</label>
            <select name="staff_id" id="staff_id" class="form-select" required>
                <option value="">-- Zgjedh punonjësin --</option>
                @foreach($staff as $member)
                    <option value="{{ $member->id }}">
                        {{ $member->emri }} {{ $member->mbiemri }} ({{ $member->pozita ?? 'Pa pozite' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="inventory_id" class="form-label">Zgjedh Pajisjen</label>
            <select name="inventory_id" id="inventory_id" class="form-select" required>
                <option value="">-- Zgjedh pajisjen --</option>
                @foreach($inventories as $inv)
                    <option value="{{ $inv->id }}" 
                        {{ (isset($selectedInventoryId) && $selectedInventoryId == $inv->id) ? 'selected' : '' }}>
                        {{ $inv->name }} ({{ $inv->serial_no ?? 'pa serial' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="start_date" class="form-label">Data e Marrjes</label>
                <input type="date" name="start_date" id="start_date" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="end_date" class="form-label">Data e Kthimit (opsionale)</label>
                <input type="date" name="end_date" id="end_date" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-success">Ruaj</button>
        <a href="{{ route('assignments.index') }}" class="btn btn-secondary">Kthehu</a>
    </form>
</div>
@endsection
