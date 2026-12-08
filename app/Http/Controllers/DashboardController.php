<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\RouteService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected RouteService $routeService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        // 1. KPI Telemetry & High Priority Incident
        $metrics = $this->shipmentService->getDashboardMetrics($user);

        // 2. Filtered Manifest Table
        $filters = [
            'search' => $request->input('search'),
            'mode' => $request->input('mode', 'all'),
            'filter' => $request->input('filter', 'all'),
            'carrier_id' => $request->input('carrier_id'),
        ];

        $manifests = $this->shipmentService
            ->getShipmentsQuery($user, $filters)
            ->paginate(10)
            ->withQueryString();

        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();

        // Lead shipment for Radar Display:
        // Admin & Operator get full access to all routes. Customer requires entering/selecting a specific consignment.
        $focusShipmentNumber = $request->input('focus') ?? $request->input('search');
        if ($user->isCustomer()) {
            $leadShipment = null;
            if ($focusShipmentNumber) {
                $leadShipment = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents', 'items', 'exceptions'])
                    ->where('customer_id', $user->id)
                    ->where('shipment_number', $focusShipmentNumber)
                    ->first();
            }
        } else {
            $focus = $focusShipmentNumber ?? 'AT-2026-B8910';
            $leadShipment = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents', 'items', 'exceptions'])
                ->where('shipment_number', $focus)
                ->first() ?? $metrics['shipments']->first();
        }

        $overviewCorridors = $this->routeService->getOverviewCorridors();
        $leadRouteData = $leadShipment ? $this->routeService->buildRouteForShipment($leadShipment) : null;

        return view('dashboard.index', compact(
            'metrics',
            'manifests',
            'leadShipment',
            'leadRouteData',
            'overviewCorridors',
            'carriers',
            'locations',
            'filters'
        ));
    }
}
