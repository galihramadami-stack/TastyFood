<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Tasty Food</title>
    
    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    {{-- AOS (Animate On Scroll) --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    @stack('styles')
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden; 
            margin: 0; 
            padding: 0; 
        }

        /* Global Page Entry */
        .page-entry {
            animation: fadeIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        main {
            flex-grow: 1;
        }

        .footer-link { 
            color: #6c757d; 
            text-decoration: none; 
            font-size: 0.9rem; 
            transition: 0.3s; 
        }
        .footer-link:hover { 
            color: #fff; 
            padding-left: 5px; 
        }

        .social-box { 
            width: 40px; 
            height: 40px; 
            background: #222; 
            color: #fff; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 50%; 
            text-decoration: none; 
            transition: 0.3s; 
        }
        .social-box:hover { 
            background: #fff; 
            color: #000; 
            transform: translateY(-3px); 
        }
    </style>
</head>

<body class="bg-white text-gray-900">

    {{-- NAVBAR --}}
    @include('layouts.partials.navbar')

    {{-- MAIN CONTENT --}}
    <main class="page-entry">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.partials.footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });

            const btn = document.getElementById('hamburger-btn');
            const menu = document.getElementById('mobile-menu');
            if(btn && menu) {
                btn.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                    menu.classList.toggle('flex');
                });
            }
        });
    </script>
</body>
</html>
