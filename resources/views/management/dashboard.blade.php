<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Dashboard - Foundation Digital Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 12px 20px;
            border-radius: 10px;
            margin: 2px 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #7f1d1d;
            background: rgba(255, 255, 255, 0.9);
            transform: translateX(5px);
        }
        .main-content {
            background: #faf7f2;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
        }
        .card:hover { transform: translateY(-4px); }
        .stat-card {
            background: linear-gradient(135deg, #dc2626 0%, #f59e0b 100%);
            color: white;
        }
        .stat-icon { font-size: 2.3rem; opacity: 0.9; }
        .navbar-brand { font-weight: 700; color: #dc2626 !important; }
        .badge-soft {
            background: rgba(245, 158, 11, 0.12);
            color: #92400e;
            border: 1px solid rgba(245, 158, 11, 0.25);
        }
        .btn-cta {
            background: linear-gradient(135deg, #f59e0b 0%, #dc2626 100%);
            color: #fff;
            border: none;
        }
        .btn-cta:hover { opacity: 0.95; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h5 class="text-white mb-4">
                        <i class="fas fa-briefcase me-2"></i>Management Panel
                    </h5>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="{{ route('management.dashboard') }}">
                            <i class="fas fa-gauge-high me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-pie me-2"></i>Analytics
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-hand-holding-heart me-2"></i>Campaigns
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-people-group me-2"></i>Teams
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-file-invoice-dollar me-2"></i>Finance
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-gear me-2"></i>Settings
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Top Navigation -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                    <div class="container-fluid">
                        <span class="navbar-brand">Management Dashboard</span>
                        <div class="navbar-nav ms-auto">
                            <div class="nav-item d-flex align-items-center gap-2 me-3">
                                <span class="badge badge-soft">Role: Management</span>
                            </div>
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-tie me-1"></i>
                                    {{ Auth::user()->name ?? 'Manager' }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#">
                                        <i class="fas fa-user me-2"></i>Profile
                                    </a></li>
                                    <li><a class="dropdown-item" href="#">
                                        <i class="fas fa-gear me-2"></i>Settings
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-right-from-bracket me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Dashboard Content -->
                <div class="container-fluid p-4">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h2>Welcome, {{ Auth::user()->name ?? 'Manager' }}!</h2>
                            <p class="text-muted">Overview of your foundation's performance and operations.</p>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-dollar-sign stat-icon"></i>
                                    <h3 class="mt-2">RM 0</h3>
                                    <p class="mb-0">Monthly Donations</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-line stat-icon"></i>
                                    <h3 class="mt-2">0%</h3>
                                    <p class="mb-0">Campaign Growth</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-users stat-icon"></i>
                                    <h3 class="mt-2">0</h3>
                                    <p class="mb-0">Active Donors</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-alt stat-icon"></i>
                                    <h3 class="mt-2">0</h3>
                                    <p class="mb-0">Upcoming Events</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity and Tasks -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <i class="fas fa-clipboard-list me-2"></i>Key Activities
                                    </h5>
                                    <a href="#" class="btn btn-sm btn-cta">Create Campaign</a>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0">No key activities yet.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-bullhorn me-2"></i>Announcements
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-0">No announcements at the moment.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-bolt me-2"></i>Quick Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="#" class="btn btn-outline-warning w-100">
                                                <i class="fas fa-hand-holding-heart me-2"></i>New Campaign
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="#" class="btn btn-outline-primary w-100">
                                                <i class="fas fa-chart-bar me-2"></i>View Reports
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="#" class="btn btn-outline-secondary w-100">
                                                <i class="fas fa-users-cog me-2"></i>Manage Team
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="#" class="btn btn-outline-success w-100">
                                                <i class="fas fa-wallet me-2"></i>Update Budget
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
