<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Recuperar contraseña · ERP Perú Cloud</title><style>body{font-family:Arial,sans-serif;background:#f1f5f9;color:#172033;display:grid;place-items:center;min-height:100vh;margin:0}.box{background:white;width:min(420px,calc(100% - 32px));padding:32px;border-radius:16px;box-shadow:0 12px 30px #0f172a18}h1{margin:0 0 8px}p{color:#64748b;line-height:1.5}label{display:block;font-weight:700;font-size:13px;margin:18px 0 6px}input{width:100%;box-sizing:border-box;padding:12px;border:1px solid #cbd5e1;border-radius:8px}button{width:100%;margin-top:20px;padding:12px;border:0;border-radius:8px;background:#1d4ed8;color:#fff;font-weight:700;cursor:pointer}.error{color:#b91c1c;background:#fef2f2;padding:10px;border-radius:8px}.success{color:#166534;background:#f0fdf4;padding:10px;border-radius:8px}a{color:#1d4ed8;font-weight:700}</style></head>
<body>
<div class="box">
    <h1>Recuperar contraseña</h1>
    <p>Ingresa tu correo y te enviaremos un enlace para crear una nueva contraseña.</p>
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        <button>Enviar enlace</button>
    </form>
    <p><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
</div>
</body>
</html>
