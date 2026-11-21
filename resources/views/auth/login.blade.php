@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex w-14 h-14 rounded-2xl bg-blue-600 text-white items-center justify-center font-extrabold text-2xl shadow-lg mb-3">
            CT
        </div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">CargoTrace Platform</h2>
        <p class="mt-2 text-sm text-slate-600">
            Global Shipment Visibility, Tracking & Exception Management
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow-xl shadow-slate-200/50 sm:rounded-2xl sm:px-10 border border-slate-200">
            <form class="space-y-5" method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email Address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', 'admin@cargotrace.test') }}"
                            class="appearance-none block w-full px-3 py-2.5 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required value="password123"
                            class="appearance-none block w-full px-3 py-2.5 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded">
                        <label for="remember" class="ml-2 block text-xs text-slate-600 font-medium">Remember me</label>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        Sign In to Dashboard
                    </button>
                </div>
            </form>

            <!-- Quick Demo Login Selection -->
            <div class="mt-6 pt-6 border-t border-slate-200">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider text-center mb-3">
                    Fast Demo Account Switcher
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillAndSubmit('admin@cargotrace.test', 'password123')"
                        class="px-2 py-2 text-xs font-medium bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 rounded-lg text-center transition">
                        <div class="font-bold">Admin</div>
                        <div class="text-[10px] text-purple-500">Full Access</div>
                    </button>
                    <button type="button" onclick="fillAndSubmit('operator@cargotrace.test', 'password123')"
                        class="px-2 py-2 text-xs font-medium bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-center transition">
                        <div class="font-bold">Operator</div>
                        <div class="text-[10px] text-amber-500">Logistics Hub</div>
                    </button>
                    <button type="button" onclick="fillAndSubmit('customer@cargotrace.test', 'password123')"
                        class="px-2 py-2 text-xs font-medium bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-center transition">
                        <div class="font-bold">Customer</div>
                        <div class="text-[10px] text-emerald-500">Shipment Owner</div>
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
