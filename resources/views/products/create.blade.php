<x-app-layout>
    <!-- Navbar -->
    <nav class="bg-purple-500 shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">👜 PurseValley Admin</h1>
            <button id="themeToggle" class="px-3 py-2 bg-white text-purple-500 rounded-md hover:bg-gray-100 transition">
                🌙
            </button>
        </div>
    </nav>

    <!-- Add Product Section -->
    <section id="add-product" class="bg-purple-50 min-h-screen py-12">
        <x-slot name="header">
            <h2 class="font-semibold text-2xl text-purple-800 leading-tight">
                {{ __('Add New Designer Handbag') }}
            </h2>
        </x-slot>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div class="mb-4">
                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mt-4">
                            <x-input-label for="image" :value="__('Product Image')" />
                            <input id="image" name="image" type="file" class="block mt-1 w-full border border-purple-300 rounded-md p-2" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block mt-1 w-full border border-purple-300 rounded-md p-2" type="text" name="name" :value="old('name')" required autofocus />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" class="block mt-1 w-full border border-purple-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm p-2">{{ old('description') }}</textarea>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="price" :value="__('Price')" />
                            <x-text-input id="price" class="block mt-1 w-full border border-purple-300 rounded-md p-2" type="number" name="price" :value="old('price')" required step="0.01" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="stock" :value="__('Stock')" />
                            <x-text-input id="stock" class="block mt-1 w-full border border-purple-300 rounded-md p-2" type="number" name="stock" :value="old('stock')" required />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('products.index') }}" class="text-purple-600 hover:text-purple-800 mr-6">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button class="bg-purple-600 hover:bg-purple-700 text-white">
                                {{ __('Save Product') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-purple-900 text-purple-200 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div>
                <h5 class="text-xl font-bold text-white">👜 PurseValley Admin</h5>
                <p class="text-sm mt-2">Manage your designer handbag collection with ease.</p>
            </div>
            <p class="mt-4 md:mt-0 text-sm">&copy; {{ date('Y') }} PurseValley. All rights reserved.</p>
        </div>
    </footer>

    <!-- JS -->
    <script>
        // Floating animation example for girly style
        document.querySelectorAll('.animate-float').forEach(el => {
            el.animate([
                { transform: 'translateY(0px)' },
                { transform: 'translateY(-10px)' },
                { transform: 'translateY(0px)' }
            ], {
                duration: 4000,
                iterations: Infinity
            });
        });

        // Dark/light theme toggle
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            document.body.classList.toggle('bg-gray-900');
            document.body.classList.toggle('text-gray-100');
        });
    </script>
</x-app-layout>
