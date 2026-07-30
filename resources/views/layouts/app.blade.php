<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Talenavi')</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #e5e5e5;
        }
        .bg-red-brand { background-color: #c0191c; }
        .text-red-brand { color: #c0191c; }
        .btn-brand { background-color: #d03a17; }
        .status-badge { padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .status-pending { background-color: #f3f4f6; color: #4b5563; }
        .status-open { background-color: #dbeafe; color: #1d4ed8; }
        .status-in_progress { background-color: #fef08a; color: #854d0e; }
        .status-completed { background-color: #dcfce3; color: #15803d; }
        
        .priority-badge { padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; }
        .priority-low { border: 1px solid #22c55e; color: #22c55e; }
        .priority-medium { border: 1px solid #f59e0b; color: #f59e0b; }
        .priority-high { border: 1px solid #ef4444; color: #ef4444; }
    </style>
</head>
<body class="min-h-screen pb-12">
    
    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="/todos" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                    <img src="{{ asset('images/logo.png') }}" alt="Talenavi Logo" class="h-10 w-10 object-contain p-1 bg-black rounded-lg">
                    <span class="font-bold text-xl text-gray-900 tracking-tight">Talenavi</span>
                </a>
                <div class="flex items-center gap-4">
                    <span id="userGreeting" class="text-sm font-medium text-gray-600 hidden sm:block">Hello, User</span>
                    <button onclick="logout()" class="text-sm font-medium text-red-600 hover:text-red-800">Logout</button>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        @yield('content')
    </main>

    <script>
        const email = localStorage.getItem('userEmail');
        if (!email) {
            window.location.href = '/';
        } else {
            document.getElementById('userGreeting').innerText = 'Hello, ' + email.split('@')[0];
        }

        function logout() {
            localStorage.removeItem('userEmail');
            localStorage.removeItem('loginTime');
            window.location.href = '/';
        }
    </script>
    @yield('scripts')
</body>
</html>
