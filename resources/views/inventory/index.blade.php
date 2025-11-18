@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Lista e Inventarit</h2>
        <a href="/inventory/create" class="btn btn-primary">Shto Pajisje</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered align-middle">
        <!-- <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Emri</th>
                <th>Lloji</th>
                <th>Brendi</th>
                <th>Serial No</th>
                <th>Data e shtimit</th>
                <th>Data e editimit</th>
                <th>Veprime</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inventories as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->type }}</td>
                    <td>{{ $item->brand ?? '-' }}</td>
                    <td>{{ $item->serial_no }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="/inventory/{{ $item->id }}/edit" class="btn btn-sm btn-warning">Edito</a>

                        <form action="/inventory/{{ $item->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('A je i sigurt që dëshiron ta fshish këtë pajisje?')">
                                Fshij
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Nuk ka pajisje në inventar.</td>
                </tr>
            @endforelse
        </tbody> -->
        <thead class="table-dark">
    <tr>
        <th>#</th>
        <th>Emri</th>
        <th>Lloji</th>
        <th>Brendi</th>
        <th>Serial No</th>
        <th>Sasia</th>
        <th>Statusi</th>
        <th>Data e shtimit</th>
        <th>Data e editimit</th>
        <th>Veprime</th>
    </tr>
</thead>
<tbody>
    @forelse($inventories as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->type }}</td>
            <td>{{ $item->brand ?? '-' }}</td>
            <td>{{ $item->serial_no }}</td>

            <td>{{ $item->availableCount() }} / {{ $item->quantity }}</td>

            <td>{{ $item->status ? $item->status->name : '-' }}</td>
            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $item->updated_at->format('d/m/Y H:i') }}</td>
            <td><a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm('A je i sigurt që dëshiron ta fshish këtë pajisje?')">
                Fshij
            </button>
    </form>
    <a href="{{ route('assignments.create', ['inventory_id' => $item->id]) }}" class="btn btn-info btn-sm">📦 Cakto Stafit</a>
        <!-- <a href="{{ route('assignments.index') }}" class="btn btn-primary btn-sm">🧰 Pajisjet</a> -->
        </td>
        
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center">Nuk ka pajisje në inventar.</td>
        </tr>
    @endforelse
</tbody>

    </table>
</div>
@endsection
