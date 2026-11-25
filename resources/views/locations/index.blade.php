@extends('layouts.app')

@section('title', 'Locations - Pastel Theme')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-purple-100/70 via-violet-50/80 to-fuchsia-50/60 p-6 rounded-3xl shadow-sm shadow-purple-900/5 border border-purple-200/70">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <span class="text-[10px] font-bold text-purple-700 uppercase tracking-widest">Geographical Nodes</span>
            </div>
            <h1 class="text-2xl font-black text-purple-950 tracking-tight mt-1">Ports, Hubs &amp; Transit Terminals</h1>
            <p class="text-xs text-purple-800/70 mt-1">Geographical nodes, UN/LOCODE international port identifiers, and GPS coordinates.</p>
        </div>
        @if(Auth::user()->isAdmin())
        <button type="button" onclick="document.getElementById('newLocationModal').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2.5 rounded-xl shadow-md shadow-purple-300/40 text-xs font-bold text-white bg-gradient-to-r from-purple-500 via-violet-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 transition-all hover:scale-[1.02]">
            + Add New Location
        </button>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-purple-100 shadow-sm shadow-purple-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-purple-50/60 text-purple-900 text-[10px] uppercase tracking-wider border-b border-purple-100">
                        <th class="py-3 px-4 font-bold">Location / Terminal</th>
                        <th class="py-3 px-4 font-bold">UN/LOCODE</th>
                        <th class="py-3 px-4 font-bold">City, Country</th>
                        <th class="py-3 px-4 font-bold">Facility Type</th>
                        <th class="py-3 px-4 font-bold">Coordinates (Lat, Lng)</th>
                        <th class="py-3 px-4 font-bold">Origin Volume</th>
                        <th class="py-3 px-4 font-bold">Destination Volume</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-50">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-purple-50/30 transition">
                        <td class="py-3 px-4 font-bold text-purple-950">
                            {{ $loc->name }}
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-purple-700 font-black">
                            {{ $loc->code }}
                        </td>
                        <td class="py-3 px-4 text-purple-900 font-bold">
                            {{ $loc->city }}, {{ $loc->country }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100/80 text-purple-800 border border-purple-200">
                                {{ $loc->type }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-purple-500 font-semibold">
                            {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                        </td>
                        <td class="py-3 px-4 font-black text-purple-950">
                            {{ $loc->origin_shipments_count }}
                        </td>
                        <td class="py-3 px-4 font-black text-purple-950">
                            {{ $loc->destination_shipments_count }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-purple-400">No locations registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
        <div class="p-4 border-t border-purple-100 bg-purple-50/20">
            {{ $locations->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Location (Pastel) -->
@if(Auth::user()->isAdmin())
<div id="newLocationModal" class="hidden fixed inset-0 bg-purple-950/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-purple-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-purple-100">
            <h3 class="text-sm font-bold text-purple-950 uppercase tracking-wider">Register Location Node</h3>
            <button type="button" onclick="document.getElementById('newLocationModal').classList.add('hidden')" class="text-purple-400 hover:text-purple-600 text-lg font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('locations.store') }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Facility Name</label>
                <input type="text" name="name" required placeholder="e.g. Port of Hamburg"
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">UN/LOCODE</label>
                <input type="text" name="code" required placeholder="e.g. DEHAM"
                    class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">City</label>
                    <input type="text" name="city" required placeholder="Hamburg"
                        class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                </div>
                <div>
                    <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Country</label>
                    <input type="text" name="country" required placeholder="Germany"
                        class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="0.0001" name="latitude" required placeholder="53.5383"
                        class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                </div>
                <div>
                    <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="0.0001" name="longitude" required placeholder="9.9928"
                        class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                </div>
            </div>
            <div>
                <label class="block font-bold text-purple-900 uppercase tracking-wider mb-1">Facility Classification</label>
                <select name="type" required class="w-full px-3.5 py-2.5 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-400 bg-purple-50/20 text-purple-950">
                    <option value="PORT">PORT</option>
                    <option value="AIRPORT">AIRPORT</option>
                    <option value="WAREHOUSE">WAREHOUSE</option>
                    <option value="INLAND_HUB">INLAND_HUB</option>
                </select>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('newLocationModal').classList.add('hidden')"
                    class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-800 rounded-xl font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 text-white rounded-xl font-bold shadow-md shadow-purple-200">Save Location</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
