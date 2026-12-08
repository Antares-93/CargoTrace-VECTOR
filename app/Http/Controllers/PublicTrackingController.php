<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\RouteService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function __construct(
        protected RouteService $routeService
    ) {}
    /**
     * Display public tracking page (renders landing view with initial search if provided).
     */
    public function trackPage(Request $request, ?string $code = null): View
    {
        $search = $code ?? $request->input('search') ?? $request->input('code') ?? '';
        return view('landing', ['initialSearch' => trim($search)]);
    }

    /**
     * Search and track consignment publicly (No login required).
     */
    public function search(Request $request, ?string $code = null): JsonResponse
    {
        $rawQuery = $code ?? $request->input('code') ?? $request->input('search') ?? '';
        $query = trim((string) $rawQuery);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masukkan nomor resi, B/L, atau AWB (contoh: AT-2026-B8910).'
            ], 400);
        }

        $normalized = strtoupper($query);

        // 1. Exact match by shipment number
        $shipment = Shipment::with([
            'origin',
            'destination',
            'carrier',
            'trackingEvents.location',
            'items',
            'exceptions'
        ])
        ->where('shipment_number', $normalized)
        ->first();

        // 2. Partial match or alias fallback
        if (!$shipment) {
            $shipment = Shipment::with([
                'origin',
                'destination',
                'carrier',
                'trackingEvents.location',
                'items',
                'exceptions'
            ])
            ->where('shipment_number', 'LIKE', "%{$normalized}%")
            ->first();
        }

        // 3. Known demo aliases fallback
        if (!$shipment) {
            if (str_contains($normalized, 'A1042') || str_contains($normalized, '772') || str_contains($normalized, 'QTR') || str_contains($normalized, 'AIR')) {
                $shipment = Shipment::with([
                    'origin',
                    'destination',
                    'carrier',
                    'trackingEvents.location',
                    'items',
                    'exceptions'
                ])
                ->where('transport_mode', 'AIR')
                ->first();
            } elseif (str_contains($normalized, 'B8910') || str_contains($normalized, 'MAERSK') || str_contains($normalized, 'MSK') || str_contains($normalized, 'OCEAN')) {
                $shipment = Shipment::with([
                    'origin',
                    'destination',
                    'carrier',
                    'trackingEvents.location',
                    'items',
                    'exceptions'
                ])
                ->where('transport_mode', 'OCEAN')
                ->first();
            }
        }

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => "Nomor resi '{$query}' tidak ditemukan pada jaringan radar.",
                'suggestions' => ['AT-2026-B8910', 'AT-2026-A1042']
            ], 404);
        }

        $routeData = $this->routeService->buildRouteForShipment($shipment);

        return response()->json([
            'success' => true,
            'shipment' => [
                'id' => $shipment->id,
                'shipment_number' => $shipment->shipment_number,
                'transport_mode' => $shipment->transport_mode,
                'status' => $shipment->status,
                'status_label' => str_replace('_', ' ', $shipment->status),
                'delay_status' => $shipment->delay_status ?? 'ON_TIME',
                'delay_hours' => (int) ($shipment->delay_hours ?? 0),
                'vessel_or_flight' => $shipment->vessel_or_flight ?? ($shipment->transport_mode === 'AIR' ? 'Boeing 777-200F / QR-803F' : 'Maersk Mc-Kinney Moller'),
                'berth_number' => $shipment->berth_number ?? 'Berth 402',
                'temperature_celsius' => $shipment->temperature_celsius,
                'humidity_pct' => $shipment->humidity_pct,
                'air_speed_kts' => $shipment->air_speed_kts ?? ($shipment->transport_mode === 'AIR' ? 485 : 21),
                'air_altitude_ft' => $shipment->air_altitude_ft ?? ($shipment->transport_mode === 'AIR' ? 36000 : 0),
                'expected_departure' => $shipment->expected_departure ? $shipment->expected_departure->format('d M Y, H:i') : '-',
                'actual_departure' => $shipment->actual_departure ? $shipment->actual_departure->format('d M Y, H:i') : '-',
                'expected_arrival' => $shipment->expected_arrival ? $shipment->expected_arrival->format('d M Y, H:i') : '-',
                'estimated_arrival' => $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y, H:i') : '-',
                'estimated_arrival_iso' => $shipment->estimated_arrival ? $shipment->estimated_arrival->toIso8601String() : Carbon::now()->addDays(2)->toIso8601String(),
                'current_stage' => (int) ($shipment->current_stage ?? 3),
                'total_stages' => (int) ($shipment->total_stages ?? 4),
                'notes' => $shipment->notes,
                'consignee_name' => $shipment->consignee_name ?? 'Global Logistics Partner',
                'carrier' => [
                    'name' => $shipment->carrier->name ?? 'Global Partner Carrier',
                    'code' => $shipment->carrier->code ?? 'MSK',
                ],
                'origin' => [
                    'name' => $shipment->origin->name ?? 'Port of Tanjung Priok',
                    'code' => $shipment->origin->code ?? 'IDTPP',
                    'city' => $shipment->origin->city ?? 'Jakarta',
                    'country' => $shipment->origin->country ?? 'Indonesia',
                    'latitude' => (float) ($shipment->origin->latitude ?? -6.1017),
                    'longitude' => (float) ($shipment->origin->longitude ?? 106.8833),
                ],
                'destination' => [
                    'name' => $shipment->destination->name ?? 'Port of Rotterdam',
                    'code' => $shipment->destination->code ?? 'NLRTM',
                    'city' => $shipment->destination->city ?? 'Rotterdam',
                    'country' => $shipment->destination->country ?? 'Netherlands',
                    'latitude' => (float) ($shipment->destination->latitude ?? 51.9547),
                    'longitude' => (float) ($shipment->destination->longitude ?? 4.0531),
                ],
                'current_position' => [
                    'latitude' => (float) ($routeData['display_lat'] ?? $routeData['current_lat']),
                    'longitude' => (float) ($routeData['display_lng'] ?? $routeData['current_lng']),
                    'location_name' => $routeData['current_location_name'],
                ],
                'route' => $routeData,
                'milestones' => $this->buildMilestones($shipment, $routeData),
                'tracking_events' => $shipment->trackingEvents->map(function ($ev) {
                    return [
                        'status' => $ev->status,
                        'event_time' => $ev->event_time ? $ev->event_time->format('d M Y, H:i') : '-',
                        'description' => $ev->description,
                        'location' => $ev->location ? "{$ev->location->name} ({$ev->location->code})" : 'En Route Telemetry',
                        'latitude' => (float) $ev->latitude,
                        'longitude' => (float) $ev->longitude,
                    ];
                }),
                'items' => $shipment->items->map(function ($item) {
                    return [
                        'item_name' => $item->item_name,
                        'quantity' => $item->quantity,
                        'weight_kg' => $item->weight_kg,
                        'volume_cbm' => $item->volume_cbm,
                    ];
                }),
            ]
        ]);
    }

    /**
     * Build 4 linear journey progression milestones.
     */
    protected function buildMilestones(Shipment $shipment, array $routeData): array
    {
        $originCode = $shipment->origin->code ?? 'ORIG';
        $originName = $shipment->origin->name ?? 'Origin Terminal';
        $destCode = $shipment->destination->code ?? 'DEST';
        $destName = $shipment->destination->name ?? 'Destination Terminal';
        $currentLoc = $routeData['current_location_name'] ?? 'Koridor Internasional';

        if ($shipment->transport_mode === 'AIR') {
            return [
                [
                    'stage' => 1,
                    'title' => 'Tahap 1 • Keberangkatan',
                    'node' => "{$originName} ({$originCode})",
                    'status' => 'completed',
                    'badge' => '✓ Take-off Selesai',
                    'detail' => 'Kargo udara lolos screening keamanan & x-ray palet.'
                ],
                [
                    'stage' => 2,
                    'title' => 'Tahap 2 • Dalam Penerbangan',
                    'node' => $currentLoc,
                    'status' => $shipment->status === Shipment::STATUS_DELIVERED ? 'completed' : 'active',
                    'badge' => $shipment->status === Shipment::STATUS_DELIVERED ? '✓ Selesai' : '● ADS-B Aktif (Cruising)',
                    'detail' => 'Jelajah ketinggian 36,000 ft kecepatan 485 Kts menuju bandara tujuan.'
                ],
                [
                    'stage' => 3,
                    'title' => 'Tahap 3 • Pendekatan ATC',
                    'node' => "Koridor Udara {$destCode}",
                    'status' => $shipment->status === Shipment::STATUS_DELIVERED ? 'completed' : 'scheduled',
                    'badge' => $shipment->status === Shipment::STATUS_DELIVERED ? '✓ Selesai' : 'Terjadwal',
                    'detail' => 'Penurunan bertahap menuju pendekatan ATC bandara.'
                ],
                [
                    'stage' => 4,
                    'title' => 'Tahap 4 • Pendaratan & Unloading',
                    'node' => "{$destName} ({$destCode})",
                    'status' => $shipment->status === Shipment::STATUS_DELIVERED ? 'active' : 'scheduled',
                    'badge' => $shipment->status === Shipment::STATUS_DELIVERED ? '✓ Mendarat' : 'Estimasi Tiba',
                    'detail' => 'Pendaratan apron kargo & penyerahan dokumen AWB.'
                ],
            ];
        }

        if ($shipment->shipment_number === 'AT-2026-B8910') {
            return [
                [
                    'stage' => 1,
                    'title' => 'Tahap 1 • Pemuatan & Berangkat',
                    'node' => "{$originName} ({$originCode})",
                    'status' => 'completed',
                    'badge' => '✓ Berangkat',
                    'detail' => 'Kontainer terpasang seal & bertolak dari dermaga asal.'
                ],
                [
                    'stage' => 2,
                    'title' => 'Tahap 2 • Hub Transshipment',
                    'node' => 'Port of Singapore (PSA Pasir Panjang)',
                    'status' => 'completed',
                    'badge' => '✓ Lolos Izin Bunkering',
                    'detail' => 'Selesai inspeksi bea cukai transit & pengisian bahan bakar.'
                ],
                [
                    'stage' => 3,
                    'title' => 'Tahap 3 • Koridor Terusan Suez',
                    'node' => 'Suez Canal Anchorage (Mesir)',
                    'status' => 'active',
                    'badge' => '● Lego Jangkar (Antre Konvoi)',
                    'detail' => 'Antrean konvoi utara laut merah, telemetri AIS dipantau 24/7.'
                ],
                [
                    'stage' => 4,
                    'title' => 'Tahap 4 • Kedatangan Europort',
                    'node' => "{$destName} ({$destCode})",
                    'status' => 'scheduled',
                    'badge' => 'Estimasi Tiba',
                    'detail' => 'Sandar di Terminal 4 & proses bongkar muat otomatis.'
                ],
            ];
        }

        $isDelivered = $shipment->status === Shipment::STATUS_DELIVERED;
        $isBooked = in_array($shipment->status, [Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED], true);

        return [
            [
                'stage' => 1,
                'title' => 'Tahap 1 • Pemuatan & Berangkat',
                'node' => "{$originName} ({$originCode})",
                'status' => $isBooked ? 'active' : 'completed',
                'badge' => $isBooked ? '● Persiapan Muat' : '✓ Berangkat',
                'detail' => "Kontainer terpasang seal & bertolak dari {$originName}."
            ],
            [
                'stage' => 2,
                'title' => 'Tahap 2 • Pelayaran Laut Terbuka',
                'node' => $currentLoc,
                'status' => $isDelivered ? 'completed' : ($isBooked ? 'scheduled' : 'active'),
                'badge' => $isDelivered ? '✓ Selesai' : ($isBooked ? 'Terjadwal' : '● AIS Aktif'),
                'detail' => 'Navigasi melalui selat & jalur pelayaran internasional terbuka.'
            ],
            [
                'stage' => 3,
                'title' => 'Tahap 3 • Pendekatan Terminal Tujuan',
                'node' => "Perairan {$destCode}",
                'status' => $isDelivered ? 'completed' : 'scheduled',
                'badge' => $isDelivered ? '✓ Lolos Izin' : 'Terjadwal',
                'detail' => 'Koordinasi pandu kapal & antrean sandar dermaga tujuan.'
            ],
            [
                'stage' => 4,
                'title' => 'Tahap 4 • Sandar & Bongkar Muat',
                'node' => "{$destName} ({$destCode})",
                'status' => $isDelivered ? 'active' : 'scheduled',
                'badge' => $isDelivered ? '✓ Selesai' : 'Estimasi Tiba',
                'detail' => "Sandar di {$destName} & penyerahan kargo."
            ],
        ];
    }
}
