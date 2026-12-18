<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Solicitar cuenta · ERP Perú Cloud</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: linear-gradient(180deg, #0b1528 0%, #0f1e38 240px, #f1f5f9 240px, #f1f5f9 100%);
            min-height: 100vh;
            margin: 0;
            color: #0f172a;
            padding: 36px 20px 60px;
            display: grid;
            place-items: center;
        }
        .box {
            background: #ffffff;
            width: min(840px, 100%);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.15);
        }
        .box-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 13px;
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 6px 12px;
            border-radius: 999px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.025em;
        }
        p {
            color: #64748b;
            margin: 0;
            font-size: 14.5px;
        }
        .section-title {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #475569;
            margin: 22px 0 12px;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .field {
            margin: 0;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: #334155;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14.5px;
            font-family: inherit;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus, select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .plans {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin: 12px 0 24px;
        }
        .plan {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            cursor: pointer;
            transition: all 0.15s ease;
            background: #f8fafc;
            position: relative;
        }
        .plan:hover {
            border-color: #93c5fd;
            background: #ffffff;
        }
        .plan:has(input:checked) {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.12);
        }
        .plan strong {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .plan b {
            display: block;
            font-size: 20px;
            font-weight: 800;
            color: #1d4ed8;
            margin-bottom: 6px;
        }
        .plan small {
            display: block;
            color: #64748b;
            margin-top: 6px;
            font-size: 12px;
            line-height: 1.4;
        }
        .plan input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #2563eb;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(29, 78, 216, 0.25);
            transition: transform 0.15s, box-shadow 0.15s;
        }
        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(29, 78, 216, 0.35);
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
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
        @media(max-width: 720px) {
            .box { padding: 24px; }
            .grid, .plans { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="box">
    <div class="box-header">
        <div>
            <h1>Solicitar una cuenta empresarial</h1>
            <p>Elige un plan. El administrador revisará y activará tu solicitud.</p>
        </div>
        <span class="brand-pill">ERP Perú Cloud</span>
    </div>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('register.store') }}">
        @csrf
        <div class="section-title">1. Datos del administrador y empresa</div>
        <div class="grid">
            <div class="field">
                <label>Tu nombre</label>
                <input name="name" value="{{ old('name') }}" placeholder="Ej. Ana Mendoza" required>
            </div>
            <div class="field">
                <label>Correo</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="ana@miempresa.pe" required>
            </div>
            <div class="field">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Mínimo 8 caracteres" required>
            </div>
            <div class="field">
                <label>Confirmar contraseña</label>
                <input type="password" name="password_confirmation" placeholder="Repite tu contraseña" required>
            </div>
            <div class="field">
                <label>Nombre de empresa</label>
                <input name="company_name" value="{{ old('company_name') }}" placeholder="Nombre comercial" required>
            </div>
            <div class="field">
                <label>Razón social</label>
                <input name="legal_name" value="{{ old('legal_name') }}" placeholder="Ej. Inversiones Perú S.A.C.">
            </div>
            <div class="field">
                <label>RUC</label>
                <input name="tax_id" value="{{ old('tax_id') }}" maxlength="11" placeholder="11 dígitos">
            </div>
        </div>

        <div class="section-title">2. Selecciona tu plan</div>
        <div class="plans">
            @foreach($plans as $plan)
                <label class="plan">
                    <strong>
                        <input type="radio" name="plan_id" value="{{ $plan->id }}" @checked(old('plan_id', $plans->first()->id) == $plan->id)>
                        <span>{{ $plan->name }}</span>
                    </strong>
                    <b>S/ {{ number_format($plan->monthly_price, 2) }}/mes</b>
                    <small>{{ $plan->description }}</small>
                    <small>{{ implode(' · ', $plan->features ?? []) }}</small>
                    <small>{{ $plan->max_users ?? 'Ilimitados' }} usuario(s) · {{ $plan->max_branches >= 999 ? 'Ilimitadas' : $plan->max_branches }} sucursal(es)</small>
                </label>
            @endforeach
        </div>

        <div class="field">
            <button type="submit">Enviar solicitud</button>
        </div>
    </form>

    <p class="back-link"><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
</div>
</body>
</html>
