@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edito Historikun</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('assignments.update', $assignment->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Stafi</label>
            <input type="text" class="form-control" value="{{ $assignment->staff->first_name }} {{ $assignment->staff->last_name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Pajisja</label>
            <input type="text" class="form-control" value="{{ $assignment->inventory->name }} ({{ $assignment->inventory->serial_no ?? 'pa serial' }})" disabled>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="start_date" class="form-label">Data e Marrjes</label>
                <input type="date" name="start_date" id="start_date" class="form-control" 
                       value="{{ $assignment->start_date }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="end_date" class="form-label">Data e Kthimit (opsionale)</label>
                <input type="date" name="end_date" id="end_date" class="form-control" 
                       value="{{ $assignment->end_date }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Përditëso</button>
        <a href="{{ route('assignments.index') }}" class="btn btn-secondary">Kthehu</a>
    </form>
</div>
@endsection
