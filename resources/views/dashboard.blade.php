<x-app-layout>
<div class="py-10 bg-gradient-to-br from-violet-50 to-pink-50 min-h-screen relative overflow-hidden font-poppins">
    <!-- Floating decorative elements -->
    <div class="absolute top-20 left-10 text-4xl animate-float opacity-70">💖</div>
    <div class="absolute bottom-20 right-10 text-4xl animate-float opacity-70" style="animation-delay: 1s;">🌸</div>
    <div class="absolute top-1/2 left-20 text-4xl animate-float opacity-70" style="animation-delay: 2s;">✨</div>
    <div class="absolute top-10 right-20 text-4xl animate-float opacity-70" style="animation-delay: 0.5s;">👜</div>

    <div class="max-w-6xl mx-auto px-6">
        <div class="bg-white/95 backdrop-blur-lg p-6 rounded-3xl shadow-2xl mb-6 mt-[80px] border border-violet-200 transform transition duration-500 hover:scale-105">
            <h1 class="text-2xl font-bold text-violet-700 font-dancing">Welcome, {{ Auth::user()->name }}! 💄</h1>
            <p class="text-violet-600 mt-2">You're logged in and ready to explore luxury handbags.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white/95 backdrop-blur-lg p-4 rounded-3xl shadow-2xl border border-violet-200 transform transition duration-500 hover:scale-105 hover:shadow-violet-300/50">
                <p class="text-violet-600 font-semibold">Handbags Purchased</p>
                <h3 class="text-xl font-bold text-violet-700">12</h3>
            </div>

            <div class="bg-white/95 backdrop-blur-lg p-4 rounded-3xl shadow-2xl border border-violet-200 transform transition duration-500 hover:scale-105 hover:shadow-violet-300/50">
                <p class="text-violet-600 font-semibold">Wishlist</p>
                <h3 class="text-xl font-bold text-violet-700">7</h3>
            </div>

            <div class="bg-white/95 backdrop-blur-lg p-4 rounded-3xl shadow-2xl border border-violet-200 transform transition duration-500 hover:scale-105 hover:shadow-violet-300/50">
                <p class="text-violet-600 font-semibold">Orders</p>
                <h3 class="text-xl font-bold text-violet-700">3</h3>
            </div>

            <div class="bg-white/95 backdrop-blur-lg p-4 rounded-3xl shadow-2xl border border-violet-200 transform transition duration-500 hover:scale-105 hover:shadow-violet-300/50">
                <p class="text-violet-600 font-semibold">Messages</p>
                <h3 class="text-xl font-bold text-violet-700">1</h3>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white/95 backdrop-blur-lg p-6 rounded-3xl shadow-2xl mt-6 border border-violet-200 transform transition duration-500 hover:scale-105">
            <h3 class="text-lg font-semibold mb-3 text-violet-700 font-dancing">Recent Activity ✨</h3>
            <ul class="list-disc ml-5 text-violet-600 space-y-2">
                <li>Purchased "Elegant Clutch".</li>
                <li>Added "Designer Tote" to wishlist.</li>
                <li>Your order #1294 was shipped.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const cards = document.querySelectorAll(".bg-white\\/95");
        const showCards = () => {
            const trigger = window.innerHeight * 0.9;
            cards.forEach(card => {
                const top = card.getBoundingClientRect().top;
                if (top < trigger) {
                    card.classList.add("opacity-100", "translate-y-0");
                }
            });
        };
        window.addEventListener("scroll", showCards);
        window.addEventListener("load", showCards);
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap');

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
</style>
</x-app-layout>
