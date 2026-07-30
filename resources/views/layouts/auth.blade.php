<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Talenavi Auth')</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #e5e5e5; /* Desktop background */
        }
        
        .bg-red-brand {
            background-color: #c0191c;
        }

        .btn-brand {
            background-color: #d03a17;
        }

        /* Mobile specific styles */
        @media (max-width: 1023px) {
            body {
                background-color: #000000;
            }
            .mobile-overlay {
                background-image: url('{{ asset('images/banner.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                opacity: 0.35;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -1;
            }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center lg:p-12">
    
    <!-- Mobile background overlay -->
    <div class="mobile-overlay lg:hidden"></div>

    <!-- Main Container -->
    <div class="w-full max-w-[1359px] h-screen lg:h-[853px] lg:bg-white lg:rounded-[20px] lg:overflow-hidden lg:shadow-2xl flex flex-col lg:flex-row relative z-10 transform scale-100 lg:scale-90 xl:scale-100 origin-center">
        
        <!-- Left Side: Banner (Hidden on mobile) -->
        <div class="hidden lg:block lg:w-[790px] relative bg-red-brand flex-shrink-0">
            <img src="{{ asset('images/banner.png') }}" alt="Talenavi Banner" class="w-full h-full object-cover">
        </div>

        <!-- Right Side: Form Container -->
        <div class="w-full lg:w-[569px] flex flex-col items-center justify-center p-6 relative h-full flex-shrink-0">
            
            <!-- Logo area -->
            <div class="flex justify-center mb-6 lg:mb-8">
                <img src="{{ asset('images/logo.png') }}" alt="Talenavi Logo" class="w-[90px] h-[90px] lg:w-[110px] lg:h-[110px] object-contain">
            </div>

            @yield('content')
            
        </div>
    </div>

    @yield('scripts')
</body>
</html>
