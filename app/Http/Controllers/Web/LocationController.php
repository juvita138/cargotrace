<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(): View
    {
        $locations = Location::withCount(['originShipments', 'destinationShipments'])->paginate(15);
        return view('locations.index', compact('locations'));
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        $this->auditService->log(
            Auth::user(),
            'CREATE',
            Location::class,
            $location->id,
            null,
            $location->toArray()
        );

        return redirect()->route('locations.index')
            ->with('success', "Location {$location->name} added successfully.");
    }
}

