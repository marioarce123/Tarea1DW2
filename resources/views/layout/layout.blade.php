<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>
    <style>
        body {
            margin: 0;
            background: #eef2f7;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }
        header {
            background: linear-gradient(135deg, #3b82f6, #a8baf8);
            padding: 20px;
            text-align: center;
            color: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        main {
            padding: 30px 20px;
            min-height: 70vh;
        }
        footer {
            background: #1e293b;
            color: #cbd5e1;
            text-align: center;
            padding: 15px 0;
            font-size: 15px;
            margin-top: 40px;
        }
        footer span {
            color: #38bdf8;
        }
    </style>
</head>

<body>

    <header>
        <h1>Mi Sitio Web</h1>
    </header>
    <main>
        @yield('contenido')
    </main>
    <footer>
        © {{ date('Y') }} | Desarrollado por <span>Mario Adalid Arce Miranda</span>
    </footer>

</body>
</html>
