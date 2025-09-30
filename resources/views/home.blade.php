<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel App</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Arial', sans-serif; }
        .navbar { box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .hero-section { background-color: #3187e9; color: white; padding: 50px 0; text-align: center; }
        .hero-section h1 { font-size: 3rem; }
        .card { margin-top: 30px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .footer { margin-top: 50px; padding: 20px 0; background-color: #f8f9fa; text-align: center; }
        .footer p { margin: 0; font-size: 0.9rem; color: #6c757d; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">My Laravel App</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-6 mb-2">Welcome, {{ $username }}!</h1>
            <p class="lead mb-0">Last login: {{ $last_login }}</p>
        </div>
    </section>

    <!-- Content Section -->
    <section id="content" class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <!-- Pendidikan -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Riwayat Pendidikan</h5>
                        <ul class="list-group">
                            @foreach ($list_pendidikan as $item)
                                <li class="list-group-item">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- About -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">About Our Application</h5>
                        <p class="card-text">Aplikasi ini dibangun dengan Laravel dan Bootstrap agar lebih cepat, rapi, dan responsif.</p>
                        <a href="#" class="btn btn-primary">Explore More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Alerts -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Alerts</h5>
                        <div class="alert alert-primary">Informational alert</div>
                        <div class="alert alert-success">Success alert</div>
                        <div class="alert alert-warning">Warning alert</div>
                        <div class="alert alert-danger">Danger alert</div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Table Example</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Ani</td>
                                        <td>Admin</td>
                                        <td><span class="badge text-bg-success">Active</span></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Budi</td>
                                        <td>User</td>
                                        <td><span class="badge text-bg-secondary">Inactive</span></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Cici</td>
                                        <td>Editor</td>
                                        <td><span class="badge text-bg-warning">Pending</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small mb-0">Gunakan <code>.table-striped</code> untuk tambahan styling.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} My Laravel App. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
