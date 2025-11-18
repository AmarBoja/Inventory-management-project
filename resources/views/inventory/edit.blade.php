@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edito Pajisjen</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/inventory/{{ $inventory->id }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Emri</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $inventory->name }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Lloji</label>
            <input type="text" name="type" id="type" class="form-control" value="{{ $inventory->type }}" required>
        </div>

        <div class="mb-3">
            <label for="brand" class="form-label">Brendi</label>
            <input type="text" name="brand" id="brand" class="form-control" value="{{ $inventory->brand }}">
        </div>

        <div class="mb-3">
            <label for="serial_no" class="form-label">Serial No</label>
            <input type="text" name="serial_no" id="serial_no" class="form-control" value="{{ $inventory->serial_no }}" required>
        </div>

            <div class="mb-3">
    <label class="form-label">Sasia (Quantity)</label>
    <input type="number" name="quantity" class="form-control" min="1"
           value="{{ $inventory->quantity }}">
</div>

        <div class="mb-3">
    <label for="status_id" class="form-label">Statusi</label>
    <select name="status_id" id="status_id" class="form-select">
        <option value="">-- Zgjedh statusin --</option>
        @foreach($statuses as $status)
            <option value="{{ $status->id }}" 
                {{ $inventory->status_id == $status->id ? 'selected' : '' }}>
                {{ $status->name }}
            </option>
        @endforeach
    </select>
</div>


        <button type="submit" class="btn btn-primary">Përditëso</button>
        <a href="/inventory" class="btn btn-secondary">Kthehu</a>
    </form>
</div>
@endsection
