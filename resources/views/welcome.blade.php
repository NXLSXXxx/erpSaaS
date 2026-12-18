<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ERP Perú Cloud · Sistema de Gestión Empresarial y Facturación</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #071022;
            --bg-card: #0f1d36;
            --primary: #2563eb;
            --primary-light: #60a5fa;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 20% 0%, #172e5c 0%, #071022 55%);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            font-weight: 800;
            font-size: 19px;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: grid;
            place-items: center;
            font-size: 15px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.45);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.4);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.55);
        }
        .btn-ghost {
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }
        .hero {
            padding: 80px 0 64px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 48px;
            align-items: center;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(96, 165, 250, 0.3);
            color: #93c5fd;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        h1 {
            font-size: clamp(34px, 4.5vw, 52px);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.12;
            margin: 0 0 20px;
        }
        h1 span {
            background: linear-gradient(90deg, #60a5fa, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .lead {
            color: var(--text-muted);
            font-size: 17px;
            max-width: 560px;
            margin: 0 0 32px;
        }
        .hero-cta {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        .preview-card {
            background: rgba(15, 29, 54, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .preview-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }
        .stat-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            padding: 14px;
        }
        .stat-box small {
            display: block;
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 600;
        }
        .stat-box strong {
            display: block;
            font-size: 20px;
            margin-top: 4px;
            color: #fff;
        }
        .features {
            padding: 40px 0 80px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 24px;
        }
        .feature-card h3 {
            margin: 12px 0 8px;
            font-size: 17px;
        }
        .feature-card p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }
        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
            display: grid;
            place-items: center;
            font-weight: 800;
        }
        @media (max-width: 860px) {
            .hero { grid-template-columns: 1fr; padding: 48px 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-logo">EP</span>
            <span>ERP Perú Cloud</span>
        </a>
        @if (Route::has('login'))
            <nav class="nav-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Ir al Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Ingresar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Solicitar cuenta</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <section class="hero">
        <div>
            <span class="badge">Diseñado para empresas en Perú · Soles (S/) & IGV 18%</span>
            <h1>Control total de tu empresa en <span>una sola plataforma</span></h1>
            <p class="lead">
                Gestiona punto de venta (POS), inventario multialmacén, compras, caja, cuentas por cobrar/pagar, conciliación bancaria y comprobantes electrónicos en tiempo real.
            </p>
            <div class="hero-cta">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Abrir panel empresarial</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Empezar ahora</a>
                    @endif
                    <a href="{{ route('login') }}" class="btn btn-ghost">Acceder a mi cuenta</a>
                @endauth
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-header">
                <div>
                    <div style="font-size:12px;color:#94a3b8;font-weight:600">RESUMEN OPERATIVO</div>
                    <div style="font-weight:700;font-size:16px">Multi-sucursal & Tiempo Real</div>
                </div>
                <span class="badge" style="margin:0;background:rgba(16,185,129,0.15);color:#34d399;border-color:rgba(52,211,153,0.3)">SUNAT Ready</span>
            </div>
            <div class="preview-stats">
                <div class="stat-box">
                    <small>FACTURACIÓN Y POS</small>
                    <strong>Boletas y Facturas</strong>
                </div>
                <div class="stat-box">
                    <small>KARDEX Y STOCK</small>
                    <strong>Lotes y Vencimientos</strong>
                </div>
                <div class="stat-box">
                    <small>TESORERÍA</small>
                    <strong>Caja y Bancos</strong>
                </div>
                <div class="stat-box">
                    <small>SEGURIDAD SAAS</small>
                    <strong>Roles y Auditoría</strong>
                </div>
            </div>
            <div style="font-size:12.5px;color:#94a3b8;text-align:center">
                Aislamiento por empresa, sucursales y control granular de permisos.
            </div>
        </div>
    </section>

    <section class="features">
        <div class="feature-card">
            <div class="feature-icon">POS</div>
            <h3>Ventas y Punto de Venta</h3>
            <p>Emisión ágil de ventas al contado o crédito, control de devoluciones y cálculo automático de IGV.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">INV</div>
            <h3>Inventario Multialmacén</h3>
            <p>Seguimiento de existencias por sucursal, alertas de stock mínimo y control de lotes por vencer.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">FIN</div>
            <h3>Finanzas y Conciliación</h3>
            <p>Apertura y cierre de caja, cuentas por cobrar y pagar, gastos operativos y conciliación bancaria CSV.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">FE</div>
            <h3>Comprobantes Electrónicos</h3>
            <p>Series configurables para facturas y boletas con monitor de envíos y estado de aceptación.</p>
        </div>
    </section>
</div>
</body>
</html>
