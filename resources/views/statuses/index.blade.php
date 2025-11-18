@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Statuset e Inventarit</h2>
        <a href="{{ route('statuses.create') }}" class="btn btn-primary">Shto Status</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Emri i Statusit</th>
                <th>Krijuar më</th>
                <th>Veprime</th>
            </tr>
        </thead>
        <tbody>
            @forelse($statuses as $status)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $status->name }}</td>
                    <td>{{ $status->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('statuses.edit', $status->id) }}" class="btn btn-sm btn-warning">Edito</a>

                        <form action="{{ route('statuses.destroy', $status->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('A je i sigurt që dëshiron ta fshish këtë status?')">
                                Fshij
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Nuk ka status të regjistruar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
