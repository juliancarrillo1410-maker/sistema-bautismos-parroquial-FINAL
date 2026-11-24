<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo')</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f8f3e8; color: #3b2a1c; font-family: 'Segoe UI', system-ui, sans-serif; }
        main { max-width: 520px; padding: 40px; text-align: center; background: #fffdf8; border: 1px solid #ece2cf; border-radius: 10px; }
        h1 { font-family: Georgia, serif; font-size: 26px; margin: 8px 0; }
        .codigo { color: #a8823a; font-weight: 700; letter-spacing: .1em; }
        p { color: #6b5642; line-height: 1.5; }
        a { display: inline-block; margin-top: 12px; padding: 10px 18px; border-radius: 6px; background: #3b2a1c; color: #f8f3e8; text-decoration: none; }
    </style>
</head>
<body>
    <main>
        <p class="codigo">@yield('codigo')</p>
        <h1>@yield('titulo')</h1>
        <p>@yield('mensaje')</p>
        <a href="{{ url('/') }}">Ir al inicio</a>
    </main>
</body>
</html>
