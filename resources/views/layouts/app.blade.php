<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Buku Induk Sekolah Digital')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
     <style>
    :root {
        --primary: #6d28d9;
        --primary-soft: #ede9fe;
        --sidebar-width: 260px;

        --dark-bg: #0f172a;
        --dark-surface: #1e293b;
        --dark-border: #334155;

        --text-dark: #0f172a;
        --text-light: #e5e7eb;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* =====================
       LIGHT MODE (DEFAULT)
    ===================== */
    body.light {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f8fafc;
        color: var(--text-dark);
        min-height: 100vh;
    }

    /* Sidebar */
    body.light .sidebar {
        background: #ffffff;
        border-right: 1px solid #e5e7eb;
        box-shadow: none;
    }

    body.light .sidebar-header {
        background: #ffffff;
        color: var(--text-dark);
        border-bottom: 1px solid #e5e7eb;
    }

    body.light .nav-section-title {
        color: #64748b;
    }

    body.light .nav-link {
        color: #334155;
    }

    body.light .nav-link:hover,
    body.light .nav-link.active {
        background: var(--primary-soft);
        color: var(--primary) !important;
        transform: none;
        box-shadow: none;
    }

    /* Main Content */
    .main-content {
        margin-left: var(--sidebar-width);
        padding: 30px;
        min-height: 100vh;
    }

    body.light .content-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: none;
        padding: 30px;
        margin-bottom: 30px;
    }

    /* Table */
    body.light .table thead {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* Form */
    body.light .form-control,
    body.light .form-select {
        background: #ffffff;
        border: 1px solid #e5e7eb;
    }

    body.light .form-control:focus,
    body.light .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 .15rem rgba(109, 40, 217, .15);
    }

    /* Button */
    body.light .btn-primary {
        background: var(--primary);
        border: none;
        border-radius: 10px;
    }

    /* =====================
       DARK MODE
    ===================== */
    body.dark {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: var(--dark-bg);
        color: var(--text-light);
        min-height: 100vh;
    }

    body.dark .sidebar {
        background: var(--dark-surface);
        border-right: 1px solid var(--dark-border);
    }

    body.dark .sidebar-header {
        background: var(--dark-surface);
        color: var(--text-light);
        border-bottom: 1px solid var(--dark-border);
    }

    body.dark .nav-section-title {
        color: #94a3b8;
    }

    body.dark .nav-link {
        color: #cbd5f5;
    }

    body.dark .nav-link:hover,
    body.dark .nav-link.active {
        background: rgba(109, 40, 217, 0.25);
        color: #ddd6fe !important;
        transform: none;
        box-shadow: none;
    }

    body.dark .content-card,
    body.dark .card {
        background: var(--dark-surface);
        border: 1px solid var(--dark-border);
        color: var(--text-light);
    }

    body.dark .table {
        color: var(--text-light);
    }

    body.dark .table thead {
        background: rgba(109, 40, 217, 0.3);
    }

    body.dark .form-control,
    body.dark .form-select {
        background: #020617;
        color: var(--text-light);
        border: 1px solid var(--dark-border);
    }

    body.dark .form-control::placeholder {
        color: #94a3b8;
    }

    body.dark .btn-primary {
        background: var(--primary);
        border: none;
    }

    /* Mobile */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.show {
            transform: translateX(0);
        }
        .main-content {
            margin-left: 0;
        }
    }
</style>

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --sidebar-width: 260px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow-y: auto;
            padding: 0;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 2px solid #e9ecef;
            background: var(--primary-gradient);
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .sidebar-header h4 {
            font-weight: 700;
            margin: 0;
            font-size: 1.3rem;
        }
        
        .sidebar-header p {
            font-size: 0.85rem;
            margin: 5px 0 0;
            opacity: 0.95;
        }
        
        .sidebar-nav {
            padding: 15px 0;
        }
        
        .nav-section-title {
            padding: 15px 20px 10px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6c757d;
        }
        
        .nav-link {
            color: #495057;
            padding: 12px 20px;
            margin: 3px 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .nav-link:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            transform: translateX(5px);
        }
        
        .nav-link.active {
            background: var(--primary-gradient);
            color: white !important;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        
        .nav-link .badge {
            margin-left: auto;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }
        
        .content-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        /* Buttons */
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
        }
        
        /* Tables */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead {
            background: var(--primary-gradient);
            color: white;
        }
        
        .table thead th {
            border: none;
            font-weight: 600;
            padding: 15px;
        }
        
        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        /* Forms */
        .form-control, .form-select {
            padding: 10px 15px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        
        /* Badge */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }


        body.light {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body.dark {
            background: #0f172a;
        }

        body.dark .sidebar {
            background: #020617;
            color: #e5e7eb;
        }

        body.dark .content-card,
        body.dark .card {
            background: #020617;
            color: #e5e7eb;
        }

        body.dark .table {
            color: #e5e7eb;
        }

        body.dark .form-control,
        body.dark .form-select {
            background: #020617;
            color: #e5e7eb;
            border-color: #334155;
        }

        body.dark .form-control::placeholder {
            color: #94a3b8;
        }

        body.dark .btn-primary {
            background: #6366f1;
            border-color: #6366f1;
        }


        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>📚 Buku Induk Digital</h4>
            <p>Sistem Manajemen Data Siswa</p>
        </div>
        
        <nav class="sidebar-nav">
            <!-- Dashboard -->
            <div class="nav-section-title">MENU UTAMA</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            
            <!-- Data Siswa -->
            <div class="nav-section-title">BIODATA SISWA</div>
            <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                <i class="bi bi-people-fill"></i>
                <span>Data Siswa</span>
            </a>
            
            <!-- Akademik -->
            <div class="nav-section-title">AKADEMIK</div>
            <a class="nav-link {{ request()->routeIs('grades.*') ? 'active' : '' }}" href="{{ route('grades.index') }}">
                <i class="bi bi-bar-chart-fill"></i>
                <span>Kelola Nilai</span>
            </a>
            
            <a class="nav-link {{ request()->routeIs('academic.*') ? 'active' : '' }}" href="{{ route('academic.index') }}">
                <i class="bi bi-graph-up"></i>
                <span>Perkembangan Siswa</span>
            </a>
            
            <!-- Prestasi & Kegiatan -->
            <div class="nav-section-title">PRESTASI & KEGIATAN</div>
            <a class="nav-link {{ request()->routeIs('achievements.*') ? 'active' : '' }}" href="{{ route('achievements.index') }}">
                <i class="bi bi-trophy-fill"></i>
                <span>Kelola Prestasi</span>
            </a>
            
            <a class="nav-link {{ request()->routeIs('extracurricular.*') ? 'active' : '' }}" href="{{ route('extracurricular.index') }}">
                <i class="bi bi-activity"></i>
                <span>Ekstrakurikuler</span>
            </a>
            
            <!-- Laporan -->
            <div class="nav-section-title">LAPORAN</div>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <i class="bi bi-file-earmark-text"></i>
                <span>Laporan & Cetak</span>
            </a>
            
            <!-- Pengaturan -->
            <div class="nav-section-title">PENGATURAN</div>
            <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                <i class="bi bi-gear-fill"></i>
                <span>Pengaturan</span>
            </a>
            
            <hr class="my-3 mx-3">
            
            <!-- Logout -->
            <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
            
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Alerts -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Ada kesalahan input:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <!-- Content -->
        @yield('content')
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Confirm delete
        function confirmDelete(form) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                form.submit();
            }
        }
        
    </script>
  <a class="nav-link text-danger" href="#" onclick="confirmLogout(event)">
    <i class="bi bi-box-arrow-right"></i>
    <span>Logout</span>
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

<script>
function confirmLogout(event) {
    event.preventDefault();
    if (confirm('Apakah Anda yakin ingin logout?')) {
        document.getElementById('logout-form').submit();
    }
}
</script>  
    @stack('scripts')
</body>
</html>
