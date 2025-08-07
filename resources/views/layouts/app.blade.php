<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Gestion Employés')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar fixée en haut -->
    <nav class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
        <div class="text-xl font-bold">Gestion Employés</div>
        <div>
            @guest
                <a href="{{ route('login') }}" class="mr-4 text-blue-600 hover:underline">Login</a>
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
            @else
                <span class="mr-4">Bonjour, {{ Auth::user()->name }}</span>

                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="mr-4 text-blue-600 hover:underline">Dashboard Admin</a>
                @elseif (Auth::user()->role === 'manager')
                    <a href="{{ route('manager.dashboard') }}" class="mr-4 text-blue-600 hover:underline">Dashboard Manager</a>
                @else
                    <a href="{{ route('employe.dashboard') }}" class="mr-4 text-blue-600 hover:underline">Dashboard Employé</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-red-500 hover:underline">Déconnexion</button>
                </form>
            @endguest
        </div>
    </nav>

    <!-- Pour que le contenu ne soit pas caché sous la navbar fixe, on ajoute un padding top -->
    <main class="flex-1 container mx-auto p-4 pt-20">
        @yield('content')
    </main>

    <footer class="bg-gray-200 text-center p-4">
        &copy; {{ date('Y') }} - Application Gestion_Employes
    </footer>

</body>
</html>
