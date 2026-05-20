<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduShield - Student Dropout Analysis System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #1e3a8a; /* Deep blue */
            --primary-light: #3b82f6;
            --secondary: #10b981; /* Emerald green */
            --accent: #f59e0b; /* Amber */
            --danger: #ef4444; /* Red */
            --dark: #0f172a;
            --light: #f8fafc;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--light);
            color: #334155;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header img {
            width: 32px;
            height: 32px;
            border-radius: 4px;
        }

        .sidebar-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-links {
            list-style: none;
            padding: 15px 0;
            flex-grow: 1;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
            gap: 12px;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: white;
        }

        .nav-link.active {
            background-color: var(--primary);
            color: white;
            border-left: 3px solid var(--primary-light);
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-weight: bold;
        }

        /* Main Content */
        .main-wrapper {
            flex-grow: 1;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            height: 70px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid var(--primary-light);
        }

        .user-name {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Content Area */
        .content {
            padding: 30px;
            flex-grow: 1;
        }

        /* Utility Classes */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            padding: 20px;
            margin-bottom: 24px;
            transition: transform 0.2s ease;
        }

        .card-header {
            margin-bottom: 15px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
            border-bottom: 1px solid var(--gray-light);
            padding-bottom: 10px;
        }

        .grid {
            display: grid;
            gap: 24px;
        }

        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        /* Stats Cards */
        .stat-card {
            display: flex;
            align-items: center;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            gap: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray);
            font-weight: 500;
        }

        /* Button styles */
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary { background-color: var(--primary-light); color: white; }
        .btn-primary:hover { background-color: var(--primary); }
        
        .btn-success { background-color: var(--secondary); color: white; }
        .btn-warning { background-color: var(--accent); color: white; }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--gray-light);
        }
        th {
            background-color: #f8fafc;
            color: var(--gray);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        tr:hover { background-color: #f1f5f9; }
        
        .badge {
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-active { background-color: #dcfce7; color: #166534; }
        .badge-dropped { background-color: #fee2e2; color: #991b1b; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar-header h2, .nav-link span { display: none; }
            .main-wrapper { margin-left: 70px; }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div style="background-color: var(--primary-light); width: 32px; height: 32px; border-radius: 8px; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:18px;">E</div>
            <h2>EduShield</h2>
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('schools') }}" class="nav-link {{ request()->routeIs('schools') ? 'active' : '' }}">
                    <span class="nav-icon">🏫</span>
                    <span>Schools</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('students') }}" class="nav-link {{ request()->routeIs('students') ? 'active' : '' }}">
                    <span class="nav-icon">👥</span>
                    <span>Students</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('dropout.analysis') }}" class="nav-link {{ request()->routeIs('dropout.analysis') ? 'active' : '' }}">
                    <span class="nav-icon">📉</span>
                    <span>Dropout Analysis</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('interventions') }}" class="nav-link {{ request()->routeIs('interventions') ? 'active' : '' }}">
                    <span class="nav-icon">💡</span>
                    <span>Interventions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports') }}" class="nav-link {{ request()->routeIs('reports') ? 'active' : '' }}">
                    <span class="nav-icon">📄</span>
                    <span>Reports</span>
                </a>
            </li>
        </ul>
        <div style="padding: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <a href="#" class="nav-link" style="padding:0;">
                <span class="nav-icon">⚙️</span>
                <span>Settings</span>
            </a>
            <a href="#" class="nav-link" style="padding:10px 0 0 0; color:var(--danger);">
                <span class="nav-icon">🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <div class="topbar">
            <h1 class="page-title">@yield('title', 'Dashboard')</h1>
            <div class="user-profile">
                <span class="user-name">Welcome, Admin</span>
                <div style="width: 36px; height: 36px; background: var(--primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">A</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    @yield('scripts')
</body>
</html>
