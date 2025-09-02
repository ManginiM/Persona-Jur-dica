<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Proyecto')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (opcional) -->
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

    <!-- Header principal -->
    <header class="bg-blue-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="text-2xl font-bold">Mi Proyecto</a>

            <!-- Navegación -->
            <nav class="space-x-4 hidden md:flex">
                <a href="{{ url('/') }}" class="hover:underline">Inicio</a>
                <a href="{{ url('/persona-juridica') }}" class="hover:underline">Persona Jurídica</a>
                <a href="{{ url('/contacto') }}" class="hover:underline">Contacto</a>
            </nav>


        </div>
    </header>

    <!-- Contenido dinámico -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-blue-100 text-gray-700 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-6 text-center">
            © {{ date('Y') }} - Ludmila Ciancia Arias. Todos los derechos reservados.
        </div>
    </footer>

</body>
</html>
