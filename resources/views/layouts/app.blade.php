<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') · ERP Perú Cloud</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-subtle: #f8fafc;
            --bg-sidebar: #0b1528;
            --bg-sidebar-elevated: #13223f;
            --text-main: #0f172a;
            --text-secondary: #334155;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-subtle: #f1f5f9;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
            --success: #059669;
            --success-soft: #ecfdf5;
            --success-border: #a7f3d0;
            --warning: #d97706;
            --warning-soft: #fffbeb;
            --warning-border: #fde68a;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;
            --info: #4f46e5;
            --info-soft: #eef2ff;
            --info-border: #c7d2fe;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-xs: 0 1px 2px 0 rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 3px 0 rgba(15, 23, 42, 0.06), 0 1px 2px -1px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.06), 0 2px 4px -2px rgba(15, 23, 42, 0.04);
            --font-sans: 'Plus Jakarta Sans', Inter, system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: var(--font-sans);
            background: var(--bg-body);
            color: var(--text-main);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        aside {
            width: 272px;
            background: linear-gradient(180deg, #0b1528 0%, #0f1e38 100%);
            color: #cbd5e1;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 40;
        }

        aside::-webkit-scrollbar {
            width: 5px;
        }
        aside::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 999px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 8px 20px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
        }

        .brand-logo, .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            display: grid;
            place-items: center;
            color: #ffffff;
            font-weight: 800;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.45);
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-weight: 800;
            color: #ffffff;
            font-size: 16px;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
            margin-top: 2px;
        }

        /* Context Switcher Box */
        .context-box, .context {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: var(--radius-md);
            padding: 12px;
            margin-bottom: 18px;
        }

        .context-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .context-label a, .context a {
            color: #60a5fa;
            text-decoration: none;
            font-size: 11px;
            text-transform: none;
            letter-spacing: normal;
            font-weight: 600;
        }

        .context-label a:hover, .context a:hover {
            text-decoration: underline;
        }

        aside select {
            width: 100%;
            background: #13223f;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            outline: none;
            transition: border-color 0.15s, background-color 0.15s;
        }

        aside select:hover, aside select:focus {
            border-color: #60a5fa;
            background: #172a4d;
        }

        /* Navigation */
        nav {
            flex: 1;
        }

        nav small {
            display: block;
            color: #64748b;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin: 18px 10px 6px;
        }

        nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 9px;
            margin: 2px 0;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        nav a svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.75;
            transition: opacity 0.15s ease, transform 0.15s ease;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        nav a:hover svg {
            opacity: 1;
        }

        nav a.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.35);
        }

        nav a.active svg {
            opacity: 1;
        }

        .sidebar-footer, .logout {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .user-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            padding: 0 4px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(96, 165, 250, 0.35);
            color: #93c5fd;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .user-meta {
            min-width: 0;
            flex: 1;
        }

        .user-name {
            color: #f8fafc;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-email {
            color: #94a3b8;
            font-size: 11px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Main Area & Topbar */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .mobile-toggle {
            display: none;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
            color: var(--text-main);
        }

        .context-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .context-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #10b981;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        main {
            padding: 32px 36px 48px;
            flex: 1;
            max-width: 1360px;
            width: 100%;
            margin: 0 auto;
        }

        .page {
            max-width: 1360px;
            margin: 0 auto;
        }

        /* Page Toolbar */
        .toolbar, .topline {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 4px 0 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-main);
            line-height: 1.2;
        }

        h2 {
            margin: 0 0 14px;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.015em;
            color: var(--text-main);
        }

        .eyebrow {
            color: var(--primary);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.09em;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .muted {
            color: var(--text-muted);
            font-size: 14px;
            margin: 4px 0 0;
        }

        /* KPI Cards */
        .cards, .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .card, .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .card:hover, .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .card::before, .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), #60a5fa);
        }

        .card.card-emerald::before {
            background: linear-gradient(90deg, #059669, #34d399);
        }

        .card.card-amber::before {
            background: linear-gradient(90deg, #d97706, #fbbf24);
        }

        .card.card-rose::before {
            background: linear-gradient(90deg, #e11d48, #fb7185);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .card .label, .stat-card .label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--primary-soft);
            color: var(--primary);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .card-emerald .card-icon {
            background: var(--success-soft);
            color: var(--success);
        }

        .card-amber .card-icon {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .card-rose .card-icon {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .card .value, .stat-card .value {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.03em;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        /* Layout Grids & Panels */
        .grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .panel {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 22px 24px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 20px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .panel-header h2 {
            margin: 0;
        }

        /* Tables */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 13px 12px;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 13.5px;
            vertical-align: middle;
        }

        th {
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            background: var(--bg-subtle);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        th:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        th:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        tbody tr {
            transition: background-color 0.12s ease;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        td a:not(.button) {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        td a:not(.button):hover {
            text-decoration: underline;
        }

        .font-mono {
            font-family: var(--font-mono);
            font-size: 12.5px;
        }

        .text-right {
            text-align: right;
        }

        /* Status Pills / Badges */
        .pill, .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: var(--warning-soft);
            color: var(--warning);
            border: 1px solid var(--warning-border);
            line-height: 1.2;
        }

        .pill-success {
            background: var(--success-soft);
            color: var(--success);
            border-color: var(--success-border);
        }

        .pill-warning {
            background: var(--warning-soft);
            color: var(--warning);
            border-color: var(--warning-border);
        }

        .pill-danger {
            background: var(--danger-soft);
            color: var(--danger);
            border-color: var(--danger-border);
        }

        .pill-info, .badge {
            background: var(--info-soft);
            color: var(--info);
            border-color: var(--info-border);
        }

        .pill-neutral {
            background: var(--bg-subtle);
            color: var(--text-secondary);
            border-color: var(--border-color);
        }

        /* Buttons */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border: 1px solid transparent;
            border-radius: var(--radius-sm);
            padding: 10px 16px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13.5px;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(29, 78, 216, 0.2);
            transition: all 0.15s ease;
            line-height: 1.3;
        }

        .button:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(29, 78, 216, 0.25);
        }

        .button.secondary, .secondary {
            background: var(--bg-surface);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-xs);
        }

        .button.secondary:hover, .secondary:hover {
            background: var(--bg-subtle);
            color: var(--text-main);
            border-color: #cbd5e1;
            box-shadow: var(--shadow-sm);
        }

        .button.sm {
            padding: 6px 12px;
            font-size: 12.5px;
        }

        .danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--danger-soft);
            color: var(--danger);
            border: 1px solid var(--danger-border);
            border-radius: var(--radius-sm);
            padding: 9px 14px;
            font-weight: 600;
            font-size: 13px;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .danger:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        /* Alerts */
        .success {
            background: var(--success-soft);
            color: var(--success);
            border: 1px solid var(--success-border);
            padding: 13px 16px;
            border-radius: var(--radius-md);
            margin-bottom: 18px;
            font-weight: 600;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error {
            background: var(--danger-soft);
            color: var(--danger);
            border: 1px solid var(--danger-border);
            padding: 13px 16px;
            border-radius: var(--radius-md);
            margin-bottom: 18px;
            font-weight: 600;
            font-size: 13.5px;
        }

        /* Search & Forms */
        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search input, .search select,
        .form-grid input:not([type="checkbox"]):not([type="radio"]),
        .form-grid select,
        .form-grid textarea,
        .inline-form input, .inline-form select {
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: var(--radius-sm);
            background: #ffffff;
            color: var(--text-main);
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            outline: none;
        }

        .search input, .search select {
            min-width: 200px;
            flex: 1;
        }

        .form-grid input:not([type="checkbox"]):not([type="radio"]),
        .form-grid select,
        .form-grid textarea {
            width: 100%;
        }

        .search input:focus, .search select:focus,
        .form-grid input:focus, .form-grid select:focus, .form-grid textarea:focus,
        .inline-form input:focus, .inline-form select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-grid label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .form-grid input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            vertical-align: middle;
            margin-right: 6px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .inline-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .inline-form input {
            width: 120px;
            padding: 7px 10px;
            font-size: 13px;
        }

        .inline-form select {
            padding: 7px 10px;
            font-size: 13px;
        }

        /* Line items for POS & Purchases */
        .line-item {
            grid-template-columns: 2fr 1fr 1fr auto;
            align-items: end;
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 14px;
            margin-bottom: 10px;
        }

        .summary-banner {
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
            border: 1px solid var(--primary-border);
            border-radius: var(--radius-md);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 18px 0;
        }

        .summary-banner .total-amount {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
            font-variant-numeric: tabular-nums;
        }

        /* Pagination */
        .pagination, nav[role="navigation"] {
            margin-top: 16px;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .grid, .grid-2 {
                grid-template-columns: 1fr;
            }
            .line-item {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            aside {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            }
            body.sidebar-open aside {
                transform: translateX(0);
            }
            .mobile-toggle {
                display: inline-flex;
            }
            .topbar {
                padding: 12px 20px;
            }
            main {
                padding: 20px;
            }
            .form-grid, .line-item {
                grid-template-columns: 1fr;
            }
            .toolbar {
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
@php($userCompanies = auth()->user()->is_platform_admin ? \App\Models\Company::where('active', true)->orderBy('name')->get() : auth()->user()->companies()->wherePivot('active', true)->orderBy('name')->get())
@php($activeCompany = $userCompanies->firstWhere('id', session('company_id')))
@php($accessibleBranches = $activeCompany ? auth()->user()->accessibleBranches($activeCompany) : collect())
@php($activeBranch = $accessibleBranches->firstWhere('id', session('branch_id')))

<div class="shell">
    <aside id="app-sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-logo">EP</div>
            <div class="brand-text">
                <span class="brand-title">ERP Perú Cloud</span>
                <span class="brand-subtitle">Gestión & Facturación</span>
            </div>
        </a>

        @if($userCompanies->count())
            <div class="context-box">
                <div class="context-label">
                    <span>Empresa</span>
                    <a href="{{ route('companies.index') }}">{{ auth()->user()->is_platform_admin ? 'Empresas de la plataforma' : 'Mis empresas' }}</a>
                </div>
                <form method="post" action="{{ route('company-context.switch') }}" style="margin-bottom: {{ $accessibleBranches->count() ? '10px' : '0' }}">
                    @csrf
                    <select name="company_id" onchange="this.form.submit()">
                        @foreach($userCompanies as $company)
                            <option value="{{ $company->id }}" @selected(session('company_id') == $company->id)>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </form>

                @if($accessibleBranches->count())
                    <div class="context-label" style="margin-top:8px">
                        <span>Sucursal activa</span>
                    </div>
                    <form method="post" action="{{ route('branch-context.switch') }}">
                        @csrf
                        <select name="branch_id" onchange="this.form.submit()">
                            @foreach($accessibleBranches as $branch)
                                <option value="{{ $branch->id }}" @selected(session('branch_id') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>
        @endif

        <nav>
            <small>INICIO</small>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                <span>Dashboard</span>
            </a>

            <small>OPERACIONES</small>
            @if(auth()->user()->hasPermission('sales.create'))
                <a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    <span>Ventas y POS</span>
                </a>
                <a href="{{ route('returns.index') }}" class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                    <span>Devoluciones</span>
                </a>
            @endif
            @if(auth()->user()->hasPermission('purchases.manage') && auth()->user()->hasPlanFeature('purchases'))
                <a href="{{ route('purchases.index') }}" class="{{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span>Compras</span>
                </a>
            @endif
            <a href="{{ route('cash.index') }}" class="{{ request()->routeIs('cash.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                <span>Caja</span>
            </a>
            <a href="{{ route('accounts.index') }}" class="{{ request()->routeIs('accounts.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>Cuentas</span>
            </a>

            <small>INVENTARIO</small>
            @if(auth()->user()->hasPermission('products.manage'))
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    <span>Productos</span>
                </a>
            @endif
            <a href="{{ route('inventory-alerts.index') }}" class="{{ request()->routeIs('inventory-alerts.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <span>Alertas de inventario</span>
            </a>
            @if(auth()->user()->hasPermission('companies.manage'))
                <a href="{{ route('warehouses.index') }}" class="{{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>Almacenes</span>
                </a>
            @endif

            <small>CONTACTOS</small>
            @if(auth()->user()->hasPermission('leads.manage'))
                <a href="{{ route('leads.index') }}" class="{{ request()->routeIs('leads.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 7l8 6 8-6"/></svg>
                    <span>Leads de la web</span>
                </a>
            @endif
            @if(auth()->user()->hasPermission('customers.manage') && auth()->user()->hasPlanFeature('customers'))
                <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Clientes</span>
                </a>
            @endif
            @if(auth()->user()->hasPermission('suppliers.manage') && auth()->user()->hasPlanFeature('purchases'))
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    <span>Proveedores</span>
                </a>
            @endif

            <small>FINANZAS</small>
            @if(Route::has('billing.index'))
                <a href="{{ route('billing.index') }}" class="{{ request()->routeIs('billing.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M7 15h0M2 9.5h20"/></svg>
                    <span>Mi suscripción</span>
                </a>
            @endif
            <a href="{{ route('expenses.index') }}" class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>
                <span>Gastos</span>
            </a>
            @if(auth()->user()->hasPlanFeature('banking'))
                <a href="{{ route('bank-transactions.index') }}" class="{{ request()->routeIs('bank-transactions.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 20 7 4 7"/></svg>
                    <span>Conciliación bancaria</span>
                </a>
            @endif
            @if(auth()->user()->hasPlanFeature('reports'))
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    <span>Reportes</span>
                </a>
            @endif

            <small>ADMINISTRACIÓN</small>
            <a href="{{ route('branches.index') }}" class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Sucursales</span>
            </a>
            @if(auth()->user()->hasPermission('users.manage'))
                <a href="{{ route('company-users.index') }}" class="{{ request()->routeIs('company-users.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    <span>Usuarios</span>
                </a>
            @endif
            @if(auth()->user()->hasPermission('companies.manage'))
                <a href="{{ route('company-settings.edit') }}" class="{{ request()->routeIs('company-settings.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>Configuración</span>
                </a>
                <a href="{{ route('audit-logs.index') }}" class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Auditoría</span>
                </a>
            @endif
            @if(auth()->user()->hasPlanFeature('electronic'))
                <a href="{{ route('electronic-documents.index') }}" class="{{ request()->routeIs('electronic-documents.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Facturación electrónica</span>
                </a>
            @endif

            @if(auth()->user()->is_platform_admin)
                <small>PLATAFORMA</small>
                <a href="{{ route('subscriptions.index') }}" class="{{ request()->routeIs('subscriptions.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Suscripciones</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="user-mini">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div class="user-meta">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-email">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="danger" style="width:100%">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-toggle" onclick="document.body.classList.toggle('sidebar-open')" aria-label="Menú">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                @if($activeCompany)
                    <span class="context-pill">
                        <span class="dot"></span>
                        <span>{{ $activeCompany->name }}</span>
                        @if($activeCompany->tax_id)
                            <span style="color:var(--text-muted)">· RUC {{ $activeCompany->tax_id }}</span>
                        @endif
                    </span>
                @endif
                @if($activeBranch)
                    <span class="context-pill">
                        <span>Sucursal: {{ $activeBranch->name }}</span>
                    </span>
                @endif
            </div>
            <div class="topbar-right">
                @if(auth()->user()->hasPermission('sales.create'))
                    <a href="{{ route('sales.create') }}" class="button sm">+ Punto de venta</a>
                @endif
            </div>
        </header>

        <main>
            <div class="page">
                @yield('content')
            </div>
        </main>
    </div>
</div>
</body>
</html>
