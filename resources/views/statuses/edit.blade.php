@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edito Statusin</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('statuses.update', $status->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Emri i Statusit</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $status->name }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Përditëso</button>
        <a href="{{ route('statuses.index') }}" class="btn btn-secondary">Kthehu</a>
    </form>
</div>
@endsection
