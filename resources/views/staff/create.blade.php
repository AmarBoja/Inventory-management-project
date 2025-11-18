<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Staf</title>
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
    </style>
</head>
<body>

<div class="card p-4">
    <h4 class="text-center mb-4">➕ Shto Staf të Ri</h4>

    <form method="POST" action="{{ route('staff.store') }}">
        @csrf

        <div class="mb-3">
            <label for="emri" class="form-label">Emri</label>
            <input type="text" name="emri" id="emri" class="form-control" required placeholder="Shkruaj emrin">
        </div>

        <div class="mb-3">
            <label for="mbiemri" class="form-label">Mbiemri</label>
            <input type="text" name="mbiemri" id="mbiemri" class="form-control" required placeholder="Shkruaj mbiemrin">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required placeholder="Shkruaj email-in">
        </div>

        <div class="mb-3">
            <label for="pozita" class="form-label">Pozita</label>
            <input type="text" name="pozita" id="pozita" class="form-control" required placeholder="Shkruaj pozitën">
        </div>

        <button type="submit" class="btn btn-primary w-100">Ruaj</button>
    </form>

    <a href="{{ url('/staff') }}" class="btn btn-secondary w-100 mt-2">Kthehu te Lista</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
