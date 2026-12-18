<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ingresar · ERP Perú Cloud</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #0f172a;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }
        .showcase {
            background: linear-gradient(155deg, #0b1528 0%, #172e5c 100%);
            color: #f8fafc;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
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
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.45);
        }
        .showcase-body h2 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.2;
            margin: 0 0 16px;
            max-width: 460px;
        }
        .showcase-body p {
            color: #94a3b8;
            font-size: 15.5px;
            max-width: 440px;
            line-height: 1.6;
            margin: 0 0 28px;
        }
        .feature-list {
            display: grid;
            gap: 12px;
            padding: 0;
            margin: 0;
            list-style: none;
        }
        .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #cbd5e1;
            font-weight: 500;
        }
        .feature-list li span {
            width: 22px;
            height: 22px;
            border-radius: 999px;
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            display: inline-grid;
            place-items: center;
            font-size: 12px;
            font-weight: 800;
        }
        .auth-panel {
            display: grid;
            place-items: center;
            padding: 32px 24px;
        }
        .box {
            background: #ffffff;
            width: min(430px, 100%);
            padding: 38px 36px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .subtitle {
            color: #64748b;
            margin: 0 0 24px;
            font-size: 14.5px;
        }
        .field {
            margin: 18px 0;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: #334155;
            margin-bottom: 7px;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25);
            transition: transform 0.15s, box-shadow 0.15s;
            margin-top: 6px;
        }
        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.35);
        }
        .error {
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .footer-link {
            text-align: center;
            margin: 22px 0 0;
            font-size: 14px;
            color: #64748b;
        }
        .footer-link a {
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
        }
        .footer-link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 860px) {
            body { grid-template-columns: 1fr; }
            .showcase { display: none; }
        }
    </style>
</head>
<body>
    <div class="showcase">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-logo">EP</span>
            <span>ERP Perú Cloud</span>
        </a>
        <div class="showcase-body">
            <h2>Tu operación comercial, contable y logística en un solo lugar.</h2>
            <p>Administra múltiples sucursales, almacenes, cajas y facturación electrónica con reportes gerenciales en tiempo real.</p>
            <ul class="feature-list">
                <li><span>✓</span> Punto de venta rápido y control de caja diaria</li>
                <li><span>✓</span> Alertas de stock mínimo y vencimiento de lotes</li>
                <li><span>✓</span> Cuentas por cobrar, pagar y conciliación bancaria</li>
                <li><span>✓</span> Facturación electrónica integrada</li>
            </ul>
        </div>
        <div style="font-size: 12.5px; color: #64748b;">
            © {{ date('Y') }} ERP Perú Cloud · Plataforma SaaS Empresarial
        </div>
    </div>

    <div class="auth-panel">
        <div class="box">
            <h1>ERP Perú Cloud</h1>
            <p class="subtitle">Ingresa a tu espacio empresarial</p>

            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nombre@empresa.pe" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" placeholder="••••••••" required>
                </div>
                <p class="footer-link" style="text-align:right;margin:8px 0 0"><a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a></p>
                <button type="submit">Ingresar</button>
            </form>

            <p class="footer-link">
                ¿Aún no tienes cuenta? <a href="{{ route('register') }}">Crear una cuenta empresarial</a>
            </p>
        </div>
    </div>
</body>
</html>
