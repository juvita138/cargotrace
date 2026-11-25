@extends('layouts.app')

@section('title', 'Carriers - Pastel Theme')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl shadow-sm shadow-purple-900/5 border border-purple-200/70">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <span class="text-[10px] font-bold text-purple-700 uppercase tracking-widest">Fleet Directory</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Carriers &amp; Logistics Partners</h1>
            <p class="text-xs text-purple-800/70 mt-1">Directory of maritime shipping lines, air freight forwarders, and logistics operators.</p>
        </div>
        @if(Auth::user()->isAdmin())
        <button type="button" onclick="document.getElementById('newCarrierModal').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2.5 rounded-xl shadow-md shadow-purple-300/40 text-xs font-bold text-white bg-gradient-to-r from-purple-500 via-violet-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 transition-all hover:scale-[1.02]">
            + Add New Carrier
        </button>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-purple-50/60 text-purple-900 text-[10px] uppercase tracking-wider border-b border-purple-100">
                        <th class="py-3 px-4 font-bold">Carrier Name</th>
                        <th class="py-3 px-4 font-bold">Code</th>
                        <th class="py-3 px-4 font-bold">Transport Mode</th>
                        <th class="py-3 px-4 font-bold">Contact Email</th>
                        <th class="py-3 px-4 font-bold">Phone</th>
                        <th class="py-3 px-4 font-bold">Total Shipments</th>
                        <th class="py-3 px-4 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse($carriers as $carrier)
                    <tr class="hover:bg-purple-50/30 transition">
                        <td class="py-3 px-4 font-bold text-purple-950">
                            {{ $carrier->name }}
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-purple-700 font-black">
                            {{ $carrier->code }}
                        </td>
                        <td class="py-3 px-4 font-bold">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] {{ $carrier->mode === 'SEA' ? 'bg-indigo-100/80 text-indigo-800 border border-indigo-200' : ($carrier->mode === 'AIR' ? 'bg-violet-100/80 text-violet-800 border border-violet-200' : 'bg-purple-100/80 text-purple-800 border border-purple-200') }}">
                                {{ $carrier->mode }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-purple-800">
                            {{ $carrier->contact_email ?? '-' }}
                        </td>
                        <td class="py-3 px-4 text-purple-800">
                            {{ $carrier->contact_phone ?? '-' }}
                        </td>
                        <td class="py-3 px-4 font-black text-purple-950">
                            {{ $carrier->shipments_count }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $carrier->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                                {{ $carrier->is_active ? 'ACTIVE' : 'INACTIVE' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-purple-400">No carriers registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($carriers->hasPages())
        <div class="p-4 border-t border-purple-100 bg-purple-50/20">
            {{ $carriers->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Carrier (Pastel) -->
@if(Auth::user()->isAdmin())
<div id="newCarrierModal" class="hidden fixed inset-0 bg-purple-950/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-purple-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-purple-100">
            <h3 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Add Carrier Line</h3>
            <button type="button" onclick="document.getElementById('newCarrierModal').classList.add('hidden')" class="text-purple-400 hover:text-purple-600 text-lg font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('carriers.store') }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Carrier Name</label>
                <input type="text" name="name" required placeholder="e.g. Hapag-Lloyd"
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Carrier Code</label>
                <input type="text" name="code" required placeholder="e.g. HLCU"
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Transport Mode</label>
                <select name="mode" required class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="SEA">SEA</option>
                    <option value="AIR">AIR</option>
                    <option value="LAND">LAND</option>
                    <option value="RAIL">RAIL</option>
                    <option value="MULTIMODAL">MULTIMODAL</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Contact Email</label>
                <input type="email" name="contact_email" placeholder="support@carrier.com"
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Contact Phone</label>
                <input type="text" name="contact_phone" placeholder="+1 800-123-4567"
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('newCarrierModal').classList.add('hidden')"
                    class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl font-bold shadow-md shadow-purple-200">Save Carrier</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
