<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Proyecto')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8;
        }
        .btn-primary {
            @apply bg-blue-700 text-white font-semibold py-2 px-6 rounded-full transition hover:bg-blue-800 shadow-md;
        }
        .card {
            @apply bg-white rounded-xl shadow-lg p-6 transition hover:shadow-2xl;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <!-- Header sin menú -->
    <header class="bg-blue-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
            <span class="text-2xl font-bold">ECO6-Derecho</span>
        </div>
    </header>

    <!-- Contenido dinámico -->
    <main class="flex-1">
        @yield('content')
    </main>

</body>
</html>
