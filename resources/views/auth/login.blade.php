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
            <form class="space-y-5" method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Email Address</label>
                    <div class="mt-1.5">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', 'admin@cargotrace.test') }}"
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-purple-900/80">Password</label>
                    <div class="mt-1.5">
                        <input id="password" name="password" type="password" autocomplete="current-password" required value="password123"
                            class="appearance-none block w-full px-3.5 py-2.5 border border-purple-200 rounded-xl shadow-sm placeholder-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 text-xs font-medium bg-purple-50/20 text-purple-950">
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

            <!-- Fast Demo Login Selection (Pastel Dominan Ungu) -->
            <div class="mt-6 pt-6 border-t border-purple-100">
                <div class="text-[11px] font-bold text-purple-700/80 uppercase tracking-widest text-center mb-3">
                    Fast Demo Account Switcher
                </div>
                <div class="grid grid-cols-3 gap-2.5">
                    <button type="button" onclick="fillAndSubmit('admin@cargotrace.test', 'password123')"
                        class="px-2 py-2.5 text-xs font-bold bg-purple-100/70 hover:bg-purple-200/80 text-purple-900 border border-purple-200/80 rounded-2xl text-center transition shadow-sm hover:scale-[1.02]">
                        <div class="font-extrabold">Admin</div>
                        <div class="text-[9px] text-purple-600 font-medium mt-0.5">Full Access</div>
                    </button>
                    <button type="button" onclick="fillAndSubmit('operator@cargotrace.test', 'password123')"
                        class="px-2 py-2.5 text-xs font-bold bg-violet-100/70 hover:bg-violet-200/80 text-violet-900 border border-violet-200/80 rounded-2xl text-center transition shadow-sm hover:scale-[1.02]">
                        <div class="font-extrabold">Operator</div>
                        <div class="text-[9px] text-violet-600 font-medium mt-0.5">Logistics Hub</div>
                    </button>
                    <button type="button" onclick="fillAndSubmit('customer@cargotrace.test', 'password123')"
                        class="px-2 py-2.5 text-xs font-bold bg-fuchsia-100/70 hover:bg-fuchsia-200/80 text-fuchsia-900 border border-fuchsia-200/80 rounded-2xl text-center transition shadow-sm hover:scale-[1.02]">
                        <div class="font-extrabold">Customer</div>
                        <div class="text-[9px] text-fuchsia-600 font-medium mt-0.5">Consignee</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fillAndSubmit(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
        document.getElementById('loginForm').submit();
    }
</script>
@endsection
