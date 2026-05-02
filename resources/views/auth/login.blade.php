<div>
    <div class="absolute top-9 left-12">
        <a href="{{ route('home') }}" wire:navigate
            class="block hover:scale-95 transition-all duration-300 inline-flex gap-2 items-center text-indigo-700">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-circle-arrow-left-icon lucide-circle-arrow-left">
                <circle cx="12" cy="12" r="10" />
                <path d="m12 8-4 4 4 4" />
                <path d="M16 12H8" />
            </svg> <span class="font-medium  text-md">Back</span>
        </a>
    </div>
    <div class="mb-4">
        <x-alert-message />
    </div>
    <!-- Header -->
    <div class="text-center">
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back !</h2>
            <p class="text-gray-600">Access your MarketPlace</p>
        </div>
    </div>

    <!-- Form -->
    <form wire:submit.prevent="login"
        class="mt-8 space-y-6 bg-white px-8 py-8 rounded-2xl shadow-xl shadow-indigo-100/50">

        <div class="space-y-5">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email address
                </label>
                <input id="email" wire:model="email" type="text"
                    class="appearance-none relative block w-full px-4 py-3 border border-gray-200 rounded-xl placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                    placeholder="you@example.com">
                @error('email')
                    <span class="text-sm text-rose-500">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="relative" x-data="{ show: false }">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input id="password" :type="show ? 'text' : 'password'" wire:model="password"
                    class="appearance-none relative block w-full px-4 py-3 border border-gray-200 rounded-xl placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                    placeholder="••••••••">

                <div @click="show = !show" class="absolute right-5 top-10 text-gray-500 cursor-pointer">
                    <!-- Eye (show password) -->
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                        height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    <!-- Eye Off (hide password) -->
                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                        height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M10.733 5.076A10.744 10.744 0 0 1 12 5c5 0 9.27 3.11 10.938 7a1 1 0 0 1 0 .696 10.75 10.75 0 0 1-4.043 4.568" />
                        <path d="M14.12 14.12a3 3 0 1 1-4.243-4.243" />
                        <path d="M2 2l20 20" />
                        <path
                            d="M4.94 4.94A10.75 10.75 0 0 0 1.062 12c1.668 3.89 5.938 7 10.938 7 1.44 0 2.82-.29 4.06-.82" />
                    </svg>
                </div>
                @error('password')
                    <span class="text-sm text-rose-500">{{ $message }}</span>
                @enderror
            </div>

            <!-- Terms -->
            <div class="flex items-center">
                <input id="remember_me" wire:model="remember_me" type="checkbox"
                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                <label for="remember_me" class="ml-2 block text-sm text-gray-600">
                    Remember Me


                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" wire:target="login" wire:loading.class="cursor-not-allowed opacity-50"
                class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 shadow-lg shadow-indigo-600/25">
                <span wire:target="login" wire:loading.remove> Login</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-loader-icon lucide-loader animate-spin" wire:loading wire:target="login">
                    <path d="M12 2v4" />
                    <path d="m16.2 7.8 2.9-2.9" />
                    <path d="M18 12h4" />
                    <path d="m16.2 16.2 2.9 2.9" />
                    <path d="M12 18v4" />
                    <path d="m4.9 19.1 2.9-2.9" />
                    <path d="M2 12h4" />
                    <path d="m4.9 4.9 2.9 2.9" />
                </svg>
            </button>
        </div>

        <!-- Sign Up Link -->
        <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold"
                    wire:navigate>Create one</a>
            </p>
        </div>
    </form>
</div>
