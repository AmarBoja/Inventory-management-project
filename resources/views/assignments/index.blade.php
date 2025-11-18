@php
    use Carbon\Carbon;
@endphp

@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Historiku i Pajisjeve</h2>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">➕ Cakto Pajisje</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Stafi</th>
                <th>Pajisja</th>
                <th>Serial No</th>
                <th>Data e Marrjes</th>
                <th>Data e Kthimit</th>
                <th>Veprime</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $assignment->staff->emri }} {{ $assignment->staff->last_name }}</td>
                    <td>{{ $assignment->inventory->name }}</td>
                    <td>{{ $assignment->inventory->serial_no ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($assignment->start_date)->format('d/m/Y') }}</td>
                    <td>
                        <!-- @if($assignment->end_date)
                            {{ \Carbon\Carbon::parse($assignment->end_date)->format('d/m/Y') }}
                        @else
                            <span class="badge bg-success">Aktive</span>
                        @endif -->
                                            @if($assignment->end_date)
                            @php
                                $endDate = Carbon::parse($assignment->end_date);
                            @endphp
                    
                            @if($endDate->isPast())
                                <span class="badge bg-danger">
                                    {{ $endDate->format('d/m/Y') }} (Skaduar)
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $endDate->format('d/m/Y') }}
                                </span>
                            @endif
                    
                        @else
                            <span class="badge bg-success">Aktive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('assignments.edit', $assignment->id) }}" class="btn btn-warning btn-sm">Edito</a>

                        <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('A je i sigurt që dëshiron ta fshish këtë historik?')">
                                Fshij
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Nuk ka asnjë histori të regjistruar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
