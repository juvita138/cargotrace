@extends('layouts.app')

@section('title', 'Sign In - Pastel Theme')

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex w-16 h-16 rounded-3xl bg-gradient-to-tr from-purple-500 via-violet-400 to-indigo-300 text-white items-center justify-center font-black text-2xl shadow-xl shadow-purple-300/40 mb-3">
            CT
        </div>
        <h2 class="text-3xl font-extrabold text-purple-950 tracking-tight">CargoTrace Platform</h2>
        <p class="mt-2 text-xs font-semibold text-purple-700/70 uppercase tracking-widest">
            Global Visibility &bull; Pastel Edition
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/95 backdrop-blur-md py-8 px-5 sm:px-10 shadow-2xl shadow-purple-900/5 sm:rounded-3xl border border-purple-100">
            <form class="space-y-5" method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Email Address</label>
                    <div class="mt-1.5">
                        <input id="email" name="email" type="email" autocomplete="username" autocapitalize="none" spellcheck="false" required value="{{ old('email') }}"
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Password</label>
                    <div class="mt-1.5">
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="appearance-none block w-full px-3.5 pr-12 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                            <button id="togglePasswordVisibility" type="button" aria-label="Show password" aria-pressed="false" onclick="togglePasswordFieldVisibility()"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-purple-500 hover:text-purple-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-purple-400 rounded-r-xl">
                                <svg id="showPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="hidePasswordIcon" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.584 10.587a2 2 0 002.829 2.829" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.88 5.09A10.5 10.5 0 0112 4.875c4.478 0 8.268 2.943 9.542 7a10.5 10.5 0 01-4.055 5.437M6.228 6.228A10.45 10.45 0 002.458 12c1.274 4.057 5.065 7 9.542 7 1.65 0 3.2-.382 4.583-1.064" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-purple-600 focus:ring-purple-400 border-purple-300 rounded">
                        <label for="remember" class="ml-2 block text-xs text-purple-800 font-medium">Remember me</label>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-purple-300/50 text-xs font-bold text-white bg-gradient-to-r from-purple-500 via-violet-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-400 transition-all hover:shadow-xl hover:shadow-purple-400/40">
                        Sign In to Dashboard
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-xs text-purple-700">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-bold text-purple-900 hover:underline">Create an account</a>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordFieldVisibility() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePasswordVisibility');
        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';
        toggleButton.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        toggleButton.setAttribute('aria-pressed', String(isHidden));
        document.getElementById('showPasswordIcon').classList.toggle('hidden', isHidden);
        document.getElementById('hidePasswordIcon').classList.toggle('hidden', !isHidden);
    }
</script>
@endsection
