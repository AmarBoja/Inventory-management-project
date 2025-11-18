<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Përditëso Stafin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            width: 100%;
            max-width: 500px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        h4 {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="card p-4">
    <h4 class="mb-4 text-primary">✏️ Përditëso Stafin</h4>

    <form method="POST" action="{{ route('staff.update', $person->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Emri</label>
            <input type="text" name="emri" class="form-control" value="{{ $person->emri }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mbiemri</label>
            <input type="text" name="mbiemri" class="form-control" value="{{ $person->mbiemri }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $person->email }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pozita</label>
            <input type="text" name="pozita" class="form-control" value="{{ $person->pozita }}" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Ruaj Ndryshimet</button>
        <a href="{{ route('staff.index') }}" class="btn btn-secondary w-100 mt-2">⬅️ Kthehu te Lista</a>
    </form>

    <h4 class="mt-4">Pajisjet e Caktuara</h4>

@if($person->assignments->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Pajisja</th>
                <th>Serial No</th>
                <th>Data e Marrjes</th>
                <th>Veprime</th>
            </tr>
        </thead>
        <tbody>
            @foreach($person->assignments as $as)
                <tr>
                    <td>{{ $as->inventory->name }}</td>
                    <td>{{ $as->inventory->serial_no }}</td>
                    <td>{{ $as->start_date }}</td>
                    <td>
                        <form action="{{ route('assignments.destroy', $as->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('A je i sigurt?')">
                                Largo Pajisjen
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p class="text-muted">Ky staf nuk ka pajisje të caktuara.</p>
@endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
