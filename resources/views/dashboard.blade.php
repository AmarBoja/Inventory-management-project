<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventari - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background-color: #343a40;
            color: #fff;
            padding-top: 20px;
        }
        .sidebar a {
            color: #adb5bd;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a.active, .sidebar a:hover {
            background-color: #495057;
            color: #fff;
        }
        .content {
            margin-left: 260px;
            padding: 20px;
        }
        .navbar {
            margin-left: 250px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">Inventari</h4>
        <a href="{{ url('/dashboard') }}" class="active">📊 Dashboard</a>
        <a href="{{ route('staff.index') }}">👥 Stafi</a>
        <a href="{{ route('inventory.index') }}">💻 Inventari</a>
        <a href="{{ route('statuses.index') }}">📋 Statuset</a>
        <a href="{{ route('assignments.index') }}">📜 Historiku</a>
        <hr>
        <a href="{{ route('logout') }}">🚪 Logout</a>
    </div>

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-light shadow-sm">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h5">Miresevjen, Administrator</span>
        </div>
    </nav>

    <!-- Content -->
    <div class="content">
        <!-- Dashboard Overview -->
        <section id="dashboard">
            <h3>📊 Përmbledhje</h3>
            <div class="row mt-3">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5>Stafi Total</h5>
                            <h3>{{ $totalStaff }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5>Pajisje Aktive</h5>
                            <h3>{{ $totalInv }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5>Defekte</h5>
                            <h3>{{ $defectiveCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- <hr> -->

        <!-- Staff List -->
        <!-- <section id="stafi" class="mt-4">
            <h3>👥 Lista e Stafit</h3>
            <button class="btn btn-primary btn-sm my-3">+ Shto Staf</button>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Emri</th>
                        <th>Mbiemri</th>
                        <th>Email</th>
                        <th>Pozita</th>
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Arben</td>
                        <td>Krasniqi</td>
                        <td>arben@example.com</td>
                        <td>IT Support</td>
                        <td>
                            <button class="btn btn-sm btn-warning">Edit</button>
                            <button class="btn btn-sm btn-danger">Fshi</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section> -->

        <!-- <hr> -->

        <!-- Inventory List -->
        <!-- <section id="inventari" class="mt-4">
            <h3>💻 Lista e Inventarit</h3>
            <button class="btn btn-primary btn-sm my-3">+ Shto Pajisje</button>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Emri</th>
                        <th>Lloji</th>
                        <th>Brendi</th>
                        <th>Serial No</th>
                        <th>Data e shtimit</th>
                        <th>Data e editimit</th>
                        <th>Statusi</th>
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Laptop</td>
                        <td>Elektronikë</td>
                        <td>HP</td>
                        <td>SN-38472</td>
                        <td>2025-01-12</td>
                        <td>2025-01-15</td>
                        <td><span class="badge bg-success">Në rregull</span></td>
                        <td>
                            <button class="btn btn-sm btn-warning">Edit</button>
                            <button class="btn btn-sm btn-danger">Fshi</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section> -->

        <!-- <hr> -->

        <!-- Status List -->
        <!-- <section id="statuset" class="mt-4">
            <h3>📋 Statuset e Inventarit</h3>
            <button class="btn btn-primary btn-sm my-3">+ Shto Status</button>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Emri i Statusit</th>
                        <th>Created By</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Gjendje e rregullt</td>
                        <td>Admin</td>
                        <td>2025-01-10</td>
                    </tr>
                </tbody>
            </table>
        </section> -->

        <!-- <hr> -->

        <!-- History List -->
        <!-- <section id="historiku" class="mt-4">
            <h3>📜 Historiku i Pajisjeve</h3>
            <button class="btn btn-primary btn-sm my-3">+ Regjistro Pajisje</button>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Stafi</th>
                        <th>Pajisja</th>
                        <th>Serial No</th>
                        <th>Data e dhënies</th>
                        <th>Data e kthimit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Arben Krasniqi</td>
                        <td>Laptop HP</td>
                        <td>SN-38472</td>
                        <td>2025-01-12</td>
                        <td>-</td>
                    </tr>
                </tbody>
            </table>
        </section> -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
