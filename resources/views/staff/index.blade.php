<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista e Stafit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container {
            margin-top: 50px;
        }
        .card {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">👥 Lista e Stafit</h4>
            <a href="{{ route ('dashboard') }}"  class="btn btn-light btn-sm">Dashboard</a>
            <a href="{{ route('staff.create') }}" class="btn btn-light btn-sm">+ Shto Staf</a>
        </div>
        <div class="card-body">
            @if($stafi->isEmpty())
                <p class="text-muted text-center">Nuk ka staf të regjistruar ende.</p>
            @else
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Emri</th>
                            <th>Mbiemri</th>
                            <th>Email</th>
                            <th>Pozita</th>
                            <th>Pajisjet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stafi as $person)
                            <tr>
                                <td>{{ $person->id }}</td>
                                <td>{{ $person->emri }}</td>
                                <td>{{ $person->mbiemri }}</td>
                                <td>{{ $person->email }}</td>
                                <td>{{ $person->pozita }}</td>
                                
                                <td>
    @if($person->assignments->count() > 0)
        @foreach($person->assignments as $as)
            <span class="badge bg-info text-dark">{{ $as->inventory->name }} ({{ $as->inventory->serial_no }})</span><br>
        @endforeach
    @else
        <span class="text-muted">Asnjë pajisje</span>
    @endif
</td>

                                <td>
                                    <a href="{{ route('staff.edit', $person->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('staff.destroy', $person->id) }}" method="POST" style="display:inline-block;">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('A je i sigurt qe deshiron ta fshish?')">Fshi</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
