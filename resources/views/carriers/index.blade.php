@extends('layouts.app')

@section('title', 'Carriers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Carriers & Logistics Operators</h1>
            <p class="text-sm text-slate-500 mt-1">Directory of maritime shipping lines, air freight forwarders, and logistics partners.</p>
        </div>
        @if(Auth::user()->isAdmin())
        <button type="button" onclick="document.getElementById('newCarrierModal').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition">
            + Add New Carrier
        </button>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Carrier Name</th>
                        <th class="py-3 px-4 font-semibold">Code</th>
                        <th class="py-3 px-4 font-semibold">Transport Mode</th>
                        <th class="py-3 px-4 font-semibold">Contact Email</th>
                        <th class="py-3 px-4 font-semibold">Phone</th>
                        <th class="py-3 px-4 font-semibold">Total Shipments</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($carriers as $carrier)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            {{ $carrier->name }}
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-blue-600 font-bold">
                            {{ $carrier->code }}
                        </td>
                        <td class="py-3 px-4 text-xs font-semibold">
                            <span class="px-2 py-0.5 rounded-full {{ $carrier->mode === 'SEA' ? 'bg-blue-100 text-blue-800' : ($carrier->mode === 'AIR' ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-100 text-slate-800') }}">
                                {{ $carrier->mode }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            {{ $carrier->contact_email ?? '-' }}
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            {{ $carrier->contact_phone ?? '-' }}
                        </td>
                        <td class="py-3 px-4 text-xs font-bold text-slate-700">
                            {{ $carrier->shipments_count }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $carrier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $carrier->is_active ? 'ACTIVE' : 'INACTIVE' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">No carriers registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($carriers->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $carriers->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Carrier (Admin only) -->
@if(Auth::user()->isAdmin())
<div id="newCarrierModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Add Carrier Line</h3>
            <button type="button" onclick="document.getElementById('newCarrierModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form method="POST" action="{{ route('carriers.store') }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Carrier Name</label>
                <input type="text" name="name" required placeholder="e.g. Hapag-Lloyd"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Carrier Code</label>
                <input type="text" name="code" required placeholder="e.g. HLCU"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Transport Mode</label>
                <select name="mode" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="SEA">SEA</option>
                    <option value="AIR">AIR</option>
                    <option value="LAND">LAND</option>
                    <option value="RAIL">RAIL</option>
                    <option value="MULTIMODAL">MULTIMODAL</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Contact Email</label>
                <input type="email" name="contact_email" placeholder="support@carrier.com"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Contact Phone</label>
                <input type="text" name="contact_phone" placeholder="+1 800-123-4567"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('newCarrierModal').classList.add('hidden')"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm">Save Carrier</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
