<x-guest-layout>
    <div class="max-w-md w-full bg-white/95 backdrop-blur-lg rounded-3xl shadow-2xl p-8 space-y-6 transform transition duration-500 hover:scale-105 opacity-0 translate-y-6 border border-violet-200">
        <h2 class="text-3xl font-bold text-center text-violet-700 mb-6 font-dancing animate-fade-in-down">Join Designer Handbags</h2>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" class="text-violet-600 font-semibold" />
                <x-text-input id="name" class="block mt-1 w-full border-violet-300 rounded-full focus:ring-violet-500 focus:border-violet-500 bg-violet-50" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-500" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" class="text-violet-600 font-semibold" />
                <x-text-input id="email" class="block mt-1 w-full border-violet-300 rounded-full focus:ring-violet-500 focus:border-violet-500 bg-violet-50" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" class="text-violet-600 font-semibold" />
                <x-text-input id="password" class="block mt-1 w-full border-violet-300 rounded-full focus:ring-violet-500 focus:border-violet-500 bg-violet-50" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-violet-600 font-semibold" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full border-violet-300 rounded-full focus:ring-violet-500 focus:border-violet-500 bg-violet-50" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-500" />
            </div>

            <div class="mt-4">
                {!! NoCaptcha::display() !!}
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button class="ms-4 bg-gradient-to-r from-violet-500 to-pink-500 hover:from-violet-600 hover:to-pink-600 text-white font-medium py-2 px-4 rounded-full transition shadow-lg hover:shadow-xl sparkle-effect relative">
                    {{ __('Register') }}
                </x-primary-button>
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-violet-600 hover:text-pink-500 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-500 transition" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const formCard = document.querySelector("div.max-w-md");
        setTimeout(() => {
            formCard.classList.remove("opacity-0", "translate-y-6");
            formCard.classList.add("opacity-100", "translate-y-0", "transition", "duration-700", "ease-out");
        }, 150);
    });

    // Add hover sparkle effect to button
    const button = document.querySelector('.sparkle-effect');
    if (button) {
        button.addEventListener('mouseenter', () => {
            button.classList.add('animate-pulse');
        });
        button.addEventListener('mouseleave', () => {
            button.classList.remove('animate-pulse');
        });
    }
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap');

    .sparkle-effect::before {
        content: '✨';
        position: absolute;
        top: -10px;
        left: -10px;
        animation: sparkle 2s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes sparkle {
        0%, 100% { opacity: 0.5; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.1); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }

    .animate-fade-in-down {
        animation: fadeInDown 1s ease-in-out;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</x-guest-layout>
