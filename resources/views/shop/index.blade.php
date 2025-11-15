<x-guest-layout>
  <div class="container mx-auto px-6 py-12 mt-16 bg-pink-50 min-h-screen">
    
    <!-- Page Title with feminine accent underline -->
    <h1 class="text-4xl font-extrabold text-center mb-10 text-pink-700 relative inline-block 
               after:content-[''] after:block after:w-20 after:h-1 after:bg-pink-400 after:rounded after:mx-auto after:mt-3">
              Our Shop
    </h1>

    {{-- Product Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @forelse ($products as $product)
            {{-- Use your product card component or define inline card --}}
            <x-product-card :product="$product" class="bg-white rounded-xl shadow-lg p-5 
                transform transition duration-500 opacity-0 translate-y-8 hover:scale-105 hover:shadow-xl" />
        @empty
            <p class="col-span-full text-center text-pink-400 italic">products found.</p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-10 flex justify-center">
        {{ $products->links() }}
    </div>
</div>

{{-- Scroll fade-in animation script --}}
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const cards = document.querySelectorAll(".bg-white");
        const triggerPoint = window.innerHeight * 0.9;

        const showCards = () => {
            cards.forEach(card => {
                const top = card.getBoundingClientRect().top;
                if (top < triggerPoint) {
                    card.classList.add("opacity-100", "translate-y-0");
                }
            });
        };

        window.addEventListener("scroll", showCards);
        window.addEventListener("load", showCards);
    });
</script>
</x-guest-layout>
