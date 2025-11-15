<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Designer Handbags</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'dancing': ['Dancing Script', 'cursive'],
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-down': 'fadeInDown 1s ease-in-out',
                        'fade-in-up': 'fadeInUp 1.2s ease-in-out',
                        'fade-in': 'fadeIn 1.4s ease-in-out',
                        'float': 'float 3s ease-in-out infinite',
                        'sparkle': 'sparkle 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInDown: {
                            'from': { opacity: '0', transform: 'translateY(-20px)' },
                            'to': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeInUp: {
                            'from': { opacity: '0', transform: 'translateY(20px)' },
                            'to': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeIn: {
                            'from': { opacity: '0' },
                            'to': { opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        sparkle: {
                            '0%, 100%': { opacity: '0.5', transform: 'scale(1)' },
                            '50%': { opacity: '1', transform: 'scale(1.1)' },
                        },
                    },
                },
            },
        }
    </script>
    <style>
        .sparkle-effect::before {
            content: '✨';
            position: absolute;
            top: -10px;
            left: -10px;
            animation: sparkle 2s ease-in-out infinite;
            pointer-events: none;
        }
    </style>
</head>
<body class="font-poppins text-gray-900 bg-gradient-to-br from-violet-50 to-pink-50 min-h-screen">
    <header class="fixed w-full top-0 left-0 bg-white/90 backdrop-blur-lg flex justify-between items-center px-8 py-4 shadow-lg z-50 border-b border-violet-200">
        <h1 class="text-2xl font-bold text-violet-700 font-dancing">👜 Designer Handbags</h1>
        @if (Route::has('login'))
        <nav class="flex items-center justify-end gap-4">
            @auth
            <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-2 text-violet-700 border border-violet-300 hover:border-violet-400 rounded-full text-sm leading-normal transition hover:bg-violet-50">
                Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" class="inline-block px-5 py-2 text-violet-700 border border-transparent hover:border-violet-300 rounded-full text-sm leading-normal transition hover:bg-violet-50">
                Log in
            </a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="inline-block px-5 py-2 text-violet-700 border border-violet-300 hover:border-violet-400 rounded-full text-sm leading-normal transition hover:bg-violet-50">
                Register
            </a>
            <div class="flex justify-center mt-4">
                <a href="{{ route('shop.index') }}" class="text-lg font-semibold text-violet-600 hover:text-pink-500 transition animate-float">
                    Go to Shop
                </a>
            </div>
            @endif
            @endauth
        </nav>
        @endif
    </header>
    <main class="hero flex items-center justify-center h-screen bg-gradient-to-b from-black/30 to-black/50 bg-[url('https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1600&q=80')] bg-no-repeat bg-center bg-cover text-white text-center flex-col px-8 py-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-violet-400/20 to-pink-400/20"></div>
        <div class="relative z-10">
            <h2 class="text-5xl md:text-6xl font-bold mb-4 animate-fade-in-down font-dancing text-violet-100 drop-shadow-lg">Welcome to Designer Handbags</h2>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8 leading-relaxed animate-fade-in-up text-pink-100 drop-shadow-md">Discover luxury handbags crafted with elegance and style. From timeless classics to modern designs, find your perfect accessory that speaks to your unique taste. Indulge in the glamour!</p>
            <a href="{{ route('shop.index') }}" class="bg-gradient-to-r from-violet-500 to-pink-500 text-white px-8 py-3 rounded-full text-lg font-medium cursor-pointer transition hover:from-violet-600 hover:to-pink-600 animate-fade-in shadow-lg hover:shadow-xl sparkle-effect relative">
                Browse Handbags
            </a>
        </div>
        <!-- Floating decorative elements -->
        <div class="absolute top-20 left-10 text-4xl animate-float opacity-70">💖</div>
        <div class="absolute bottom-20 right-10 text-4xl animate-float opacity-70" style="animation-delay: 1s;">🌸</div>
        <div class="absolute top-1/2 left-20 text-4xl animate-float opacity-70" style="animation-delay: 2s;">✨</div>
    </main>
    <footer class="text-center py-6 bg-gradient-to-r from-violet-900 to-pink-900 text-white font-dancing">
        © 2025 Designer Handbags | All Rights Reserved
    </footer>
    <script>
        window.addEventListener('scroll', () => {
            const hero = document.querySelector('.hero');
            const scrollY = window.scrollY;
            hero.style.opacity = 1 - scrollY / 500;
        });

        // Add hover sparkle effect to button
        const button = document.querySelector('.sparkle-effect');
        button.addEventListener('mouseenter', () => {
            button.classList.add('animate-pulse');
        });
        button.addEventListener('mouseleave', () => {
            button.classList.remove('animate-pulse');
        });
    </script>
</body>
</html>
