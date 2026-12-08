@extends('layouts.app')

@section('title', 'Create Account - CargoTrace')

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex w-16 h-16 rounded-3xl bg-gradient-to-tr from-purple-500 via-violet-400 to-indigo-300 text-white items-center justify-center font-black text-2xl shadow-xl shadow-purple-300/40 mb-3">
            CT
        </div>
        <h2 class="text-3xl font-extrabold text-purple-950 tracking-tight">Create your account</h2>
        <p class="mt-2 text-xs font-semibold text-purple-700/70 uppercase tracking-widest">
            Join CargoTrace
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/95 backdrop-blur-md py-8 px-5 sm:px-10 shadow-2xl shadow-purple-900/5 sm:rounded-3xl border border-purple-100">
            <form class="space-y-5" method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Full Name</label>
                    <div class="mt-1.5">
                        <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                    </div>
                    @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Email Address</label>
                    <div class="mt-1.5">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                    </div>
                    @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Password</label>
                    <div class="mt-1.5">
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                    </div>
                    @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Confirm Password</label>
                    <div class="mt-1.5">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                    </div>
                </div>

                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-purple-300/50 text-xs font-bold text-white bg-gradient-to-r from-purple-500 via-violet-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-400 transition-all">
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-purple-700">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold text-purple-900 hover:underline">Sign in</a>
            </div>
        </div>
    </div>
</div>
@endsection
