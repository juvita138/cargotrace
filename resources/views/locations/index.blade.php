@extends('layouts.app')

@section('title', 'Locations')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Ports, Hubs & Transit Terminals</h1>
            <p class="text-sm text-slate-500 mt-1">Geographical nodes, UN/LOCODE international port identifiers, and GPS coordinates.</p>
        </div>
        @if(Auth::user()->isAdmin())
        <button type="button" onclick="document.getElementById('newLocationModal').classList.remove('hidden')"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition">
            + Add New Location
        </button>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Location / Terminal</th>
                        <th class="py-3 px-4 font-semibold">UN/LOCODE</th>
                        <th class="py-3 px-4 font-semibold">City, Country</th>
                        <th class="py-3 px-4 font-semibold">Facility Type</th>
                        <th class="py-3 px-4 font-semibold">Coordinates (Lat, Lng)</th>
                        <th class="py-3 px-4 font-semibold">Origin Volume</th>
                        <th class="py-3 px-4 font-semibold">Destination Volume</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            {{ $loc->name }}
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-blue-600 font-bold">
                            {{ $loc->code }}
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-700 font-medium">
                            {{ $loc->city }}, {{ $loc->country }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">
                                {{ $loc->type }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-slate-500">
                            {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                        </td>
                        <td class="py-3 px-4 text-xs font-bold text-slate-700">
                            {{ $loc->origin_shipments_count }}
                        </td>
                        <td class="py-3 px-4 text-xs font-bold text-slate-700">
                            {{ $loc->destination_shipments_count }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">No locations registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $locations->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Location (Admin only) -->
@if(Auth::user()->isAdmin())
<div id="newLocationModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Register Location Node</h3>
            <button type="button" onclick="document.getElementById('newLocationModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form method="POST" action="{{ route('locations.store') }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Facility Name</label>
                <input type="text" name="name" required placeholder="e.g. Port of Hamburg"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">UN/LOCODE</label>
                <input type="text" name="code" required placeholder="e.g. DEHAM"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">City</label>
                    <input type="text" name="city" required placeholder="Hamburg"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Country</label>
                    <input type="text" name="country" required placeholder="Germany"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="0.0001" name="latitude" required placeholder="53.5383"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="0.0001" name="longitude" required placeholder="9.9928"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Facility Classification</label>
                <select name="type" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="PORT">PORT</option>
                    <option value="AIRPORT">AIRPORT</option>
                    <option value="WAREHOUSE">WAREHOUSE</option>
                    <option value="INLAND_HUB">INLAND_HUB</option>
                </select>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('newLocationModal').classList.add('hidden')"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm">Save Location</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
