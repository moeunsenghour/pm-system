<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PM System')</title>
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-surface: #1e293b;
            --sidebar-text: #cbd5e1;
            --sidebar-muted: #64748b;
            --sidebar-active: #3b82f6;
            --bg: #f1f5f9;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --warning-bg: #fef3c7;
            --warning-text: #92400e;
            --info-bg: #dbeafe;
            --info-text: #1e40af;
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
            --purple-bg: #ede9fe;
            --purple-text: #5b21b6;
            --neutral-bg: #f1f5f9;
            --neutral-text: #334155;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 248px;
            flex-shrink: 0;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            padding: 20px 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            padding: 6px 10px 20px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            margin-bottom: 16px;
        }

        .brand-mark {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: var(--sidebar-active);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
        }

        .nav-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--sidebar-muted);
            padding: 0 10px 8px;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .nav a {
            display: block;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.15s, color 0.15s;
        }

        .nav a:hover {
            background: var(--sidebar-surface);
            color: #ffffff;
        }

        .nav a.active {
            background: var(--sidebar-active);
            color: #ffffff;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(148, 163, 184, 0.16);
            padding-top: 14px;
            margin-top: 16px;
        }

        .user-summary {
            padding: 0 8px 10px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
        }

        .user-email {
            font-size: 12px;
            color: #94a3b8;
            word-break: break-all;
        }

        .user-role {
            display: inline-block;
            margin-top: 6px;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--sidebar-surface);
            color: #e2e8f0;
        }

        .logout-btn {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 8px;
            background: transparent;
            color: #e2e8f0;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }

        .logout-btn:hover {
            background: var(--sidebar-surface);
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 28px 36px;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            margin: 4px 0 0;
            font-size: 14px;
            color: var(--muted);
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .card-flush {
            padding: 0;
            overflow: hidden;
        }

        .card-title {
            margin: 0 0 14px;
            font-size: 16px;
            font-weight: 600;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-success {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-success:hover {
            background: #15803d;
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--text);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #f8fafc;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
            border-color: #bbf7d0;
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-text);
            border-color: #fecaca;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .table-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .table-link:hover {
            text-decoration: underline;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-draft { background: var(--warning-bg); color: var(--warning-text); }
        .badge-active { background: var(--success-bg); color: var(--success-text); }
        .badge-lite { background: var(--neutral-bg); color: var(--neutral-text); }
        .badge-standard { background: var(--info-bg); color: var(--info-text); }
        .badge-formal { background: var(--purple-bg); color: var(--purple-text); }
        .badge-low { background: var(--neutral-bg); color: var(--neutral-text); }
        .badge-medium { background: var(--warning-bg); color: var(--warning-text); }
        .badge-high { background: var(--danger-bg); color: var(--danger-text); }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #1e293b;
        }

        .field input[type="text"],
        .field input[type="number"],
        .field select,
        .field textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #ffffff;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .field-hint {
            margin-top: 5px;
            font-size: 12px;
            color: var(--muted);
        }

        .field-error {
            margin-top: 5px;
            font-size: 12px;
            color: var(--danger-text);
            font-weight: 500;
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding-top: 4px;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
        }

        .profile-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 14px 16px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--border);
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .meta-item dt {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .meta-item dd {
            margin: 0;
            font-size: 14px;
            font-weight: 500;
        }

        .inline-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .inline-form select {
            min-width: 240px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 820px) {
            .app-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px 16px;
            }

            .form-grid,
            .meta-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a href="{{ route('projects.index') }}" class="brand">
                <span class="brand-mark">PM</span>
                <span>PM System</span>
            </a>

            <div class="nav-label">Workspace</div>
            <nav class="nav">
                <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.index', 'projects.show') ? 'active' : '' }}">
                    Projects
                </a>
                @can('create', \App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="{{ request()->routeIs('projects.create') ? 'active' : '' }}">
                        New Project
                    </a>
                @endcan
            </nav>

            <div class="sidebar-footer">
                <div class="user-summary">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-email">{{ auth()->user()->email }}</div>
                    <span class="user-role">{{ auth()->user()->role->label() }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Log out</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="container">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
