<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CarrierRequest;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(): View
    {
        $carriers = Carrier::withCount('shipments')->paginate(15);
        return view('carriers.index', compact('carriers'));
    }

    public function store(CarrierRequest $request): RedirectResponse
    {
        $carrier = Carrier::create($request->validated());

        $this->auditService->log(
            Auth::user(),
            'CREATE',
            Carrier::class,
            $carrier->id,
            null,
            $carrier->toArray()
        );

        return redirect()->route('carriers.index')
            ->with('success', "Carrier {$carrier->name} added successfully.");
    }
}

