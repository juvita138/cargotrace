<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $shipmentQuery = Shipment::query();
        $exceptionQuery = ShipmentException::query();

        if ($user->isCustomer()) {
            $shipmentQuery->where('user_id', $user->id);
            $exceptionQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Metrics from live database
        $totalShipments = (clone $shipmentQuery)->count();
        $inTransitCount = (clone $shipmentQuery)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $shipmentQuery)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $shipmentQuery)->where('delay_status', Shipment::DELAY_DELAYED)->count();
        $openExceptionsCount = (clone $exceptionQuery)->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();

        $onTimeRate = $totalShipments > 0
            ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1)
            : 100.0;

        $exceptionRate = $totalShipments > 0
            ? round(($openExceptionsCount / $totalShipments) * 100, 1)
            : 0.0;

        // Chart Data: Status Breakdown
        $statusCounts = (clone $shipmentQuery)
            ->select('current_status', DB::raw('count(*) as count'))
            ->groupBy('current_status')
            ->pluck('count', 'current_status')
            ->toArray();

        $allStatuses = [
            Shipment::STATUS_CREATED,
            Shipment::STATUS_BOOKED,
            Shipment::STATUS_PICKED_UP,
            Shipment::STATUS_IN_TRANSIT,
            Shipment::STATUS_DELIVERED,
            Shipment::STATUS_CANCELLED,
        ];

        $statusChartData = [];
        foreach ($allStatuses as $st) {
            $statusChartData[$st] = $statusCounts[$st] ?? 0;
        }

        // Chart Data: Shipments by Carrier
        $carrierCounts = (clone $shipmentQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select('carriers.name as carrier_name', DB::raw('count(shipments.id) as count'))
            ->groupBy('carriers.name')
            ->orderBy('count', 'desc')
            ->take(6)
            ->pluck('count', 'carrier_name')
            ->toArray();

        // Recent Shipments for preview
        $recentShipments = (clone $shipmentQuery)
            ->with(['carrier', 'origin', 'destination', 'latestEvent'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent Exceptions
        $recentExceptions = (clone $exceptionQuery)
            ->with('shipment')
            ->orderBy('detected_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'onTimeRate',
            'exceptionRate',
            'statusChartData',
            'carrierCounts',
            'recentShipments',
            'recentExceptions'
        ));
    }
}
