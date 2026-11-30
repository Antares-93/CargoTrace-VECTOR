<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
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

        $routeData = $this->generateRouteWaypoints($shipment);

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
                    'latitude' => (float) ($routeData['current_lat']),
                    'longitude' => (float) ($routeData['current_lng']),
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
     * Generate corridor waypoints connecting origin to destination.
     */
    protected function generateRouteWaypoints(Shipment $shipment): array
    {
        $originLat = (float) ($shipment->origin->latitude ?? -6.1017);
        $originLng = (float) ($shipment->origin->longitude ?? 106.8833);
        $destLat = (float) ($shipment->destination->latitude ?? 51.9547);
        $destLng = (float) ($shipment->destination->longitude ?? 4.0531);

        if ($shipment->transport_mode === 'AIR') {
            // Geodesic Air Corridor (Singapore -> Frankfurt or Origin -> Dest)
            $completed = [
                [$originLat, $originLng],
                [12.0, 88.0],
                [19.0, 73.0],
                [25.0, 58.0], // Current Mid-Flight position over Arabian Sea
            ];

            $currentLat = 25.0;
            $currentLng = 58.0;
            $currentLocationName = 'Teluk Oman / Laut Arab (Jalur Udara Antar-Benua)';

            $remaining = [
                [$currentLat, $currentLng],
                [33.0, 44.0],
                [43.0, 25.0],
                [$destLat, $destLng],
            ];

            $allPoints = array_merge($completed, array_slice($remaining, 1));

            return [
                'type' => 'AIR',
                'current_lat' => $currentLat,
                'current_lng' => $currentLng,
                'current_location_name' => $currentLocationName,
                'completed_route' => $completed,
                'remaining_route' => $remaining,
                'all_points' => $allPoints,
            ];
        }

        // Ocean Maritime Navigable Corridors (Jakarta -> Singapore -> Suez -> Rotterdam)
        $completed = [
            [-6.1017, 106.8833], // Tanjung Priok
            [-5.70, 106.85],     // Laut Jawa
            [-3.00, 107.00],     
            [-1.00, 106.00],     
            [0.80, 104.50],      
            [1.2644, 103.82],    // Port of Singapore (PSA)
            [2.10, 102.00],      // Selat Malaka
            [5.00, 98.50],       
            [6.00, 95.00],       // Ujung Aceh / Laut Andaman
            [5.70, 80.50],       // Samudera Hindia (Selatan Sri Lanka)
            [9.50, 65.00],       // Laut Arab
            [12.60, 43.40],      // Selat Bab-el-Mandeb
            [19.00, 39.00],      // Laut Merah
            [27.75, 33.70],      // Teluk Suez
            [29.93, 32.56],      // Terusan Suez (Posisi Kapal Saat Ini)
        ];

        $currentLat = 29.93;
        $currentLng = 32.56;
        $currentLocationName = 'Terusan Suez (Southern Convoy Anchorage, Mesir)';

        $remaining = [
            [29.93, 32.56],
            [31.28, 32.31],      // Port Said (Laut Mediterania)
            [34.30, 25.00],      
            [36.00, 18.00],      
            [37.20, 11.50],      // Selat Sisilia
            [35.95, -5.60],      // Selat Gibraltar
            [38.70, -9.60],      // Samudra Atlantik
            [46.50, -6.00],      // Teluk Biscay
            [50.20, -1.00],      // Selat Inggris
            [51.9547, 4.0531],   // Port of Rotterdam (Tujuan Akhir)
        ];

        $allPoints = array_merge($completed, array_slice($remaining, 1));

        return [
            'type' => 'OCEAN',
            'current_lat' => $currentLat,
            'current_lng' => $currentLng,
            'current_location_name' => $currentLocationName,
            'completed_route' => $completed,
            'remaining_route' => $remaining,
            'all_points' => $allPoints,
        ];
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
                    'node' => 'Koridor Laut Arab',
                    'status' => 'active',
                    'badge' => '● ADS-B Aktif (Cruising)',
                    'detail' => 'Jelajah 36,000 ft kecepatan 485 Kts menuju Eropa.'
                ],
                [
                    'stage' => 3,
                    'title' => 'Tahap 3 • Ruang Udara Eropa',
                    'node' => 'Balkan / Central European Skyway',
                    'status' => 'scheduled',
                    'badge' => 'Terjadwal',
                    'detail' => 'Penurunan bertahap menuju pendekatan ATC bandara.'
                ],
                [
                    'stage' => 4,
                    'title' => 'Tahap 4 • Pendaratan & Unloading',
                    'node' => "{$destName} ({$destCode})",
                    'status' => 'scheduled',
                    'badge' => 'Estimasi Tiba',
                    'detail' => 'Pendaratan apron kargo & penyerahan dokumen AWB.'
                ],
            ];
        }

        // Ocean shipment stages
        return [
            [
                'stage' => 1,
                'title' => 'Tahap 1 • Pemuatan & Berangkat',
                'node' => "{$originName} ({$originCode})",
                'status' => 'completed',
                'badge' => '✓ Berangkat',
                'detail' => 'Kontainer terpasang seal & bertolak dari dermaga Jakarta.'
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
}
