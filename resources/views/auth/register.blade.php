<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1" />
            <x-text-input id="name" 
                           class="block w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-green-500 focus:ring-green-500 dark:focus:ring-offset-slate-900 dark:text-white transition-colors" 
                           type="text" 
                           name="name" 
                           :value="old('name')" 
                           required 
                           autofocus 
                           autocomplete="name" 
                           placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-xs" />
        </div>

        <!-- Email Address -->
        <div class="mt-5">
            <x-input-label for="email" :value="__('Email')" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1" />
            <x-text-input id="email" 
                           class="block w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-green-500 focus:ring-green-500 dark:focus:ring-offset-slate-900 dark:text-white transition-colors" 
                           type="email" 
                           name="email" 
                           :value="old('email')" 
                           required 
                           autocomplete="username" 
                           placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1" />

            <x-text-input id="password" 
                           class="block w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-green-500 focus:ring-green-500 dark:focus:ring-offset-slate-900 dark:text-white transition-colors" 
                           type="password"
                           name="password"
                           required 
                           autocomplete="new-password"
                           placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1" />

            <x-text-input id="password_confirmation" 
                           class="block w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-green-500 focus:ring-green-500 dark:focus:ring-offset-slate-900 dark:text-white transition-colors" 
                           type="password"
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-xs" />
        </div>

        <!-- Submit Button -->
        <div class="mt-8">
            <x-primary-button class="w-full justify-center py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-green-500/30 transition-all transform hover:-translate-y-0.5">
                {{ __('Register') }}
            </x-primary-button>
        </div>
        
        <!-- Link to Login -->
        <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-semibold text-green-600 hover:text-green-500 dark:text-green-400">
                Log in
            </a>
        </p>
    </form>
</x-guest-layout>