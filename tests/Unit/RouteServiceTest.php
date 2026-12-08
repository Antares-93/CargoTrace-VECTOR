<?php

namespace Tests\Unit;

use App\Models\Location;
use App\Models\Shipment;
use App\Services\RouteService;
use Tests\TestCase;

class RouteServiceTest extends TestCase
{
    protected RouteService $routeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeService = new RouteService();
    }

    protected function makeShipment(string $mode, string $oCode, float $oLat, float $oLng, string $dCode, float $dLat, float $dLng, string $status = Shipment::STATUS_IN_TRANSIT): Shipment
    {
        $origin = new Location([
            'code' => $oCode,
            'name' => $oCode,
            'latitude' => $oLat,
            'longitude' => $oLng,
        ]);

        $dest = new Location([
            'code' => $dCode,
            'name' => $dCode,
            'latitude' => $dLat,
            'longitude' => $dLng,
        ]);

        $shipment = new Shipment([
            'shipment_number' => 'TEST-' . $oCode . '-' . $dCode,
            'transport_mode' => $mode,
            'status' => $status,
            'current_stage' => 2,
            'total_stages' => 4,
        ]);

        $shipment->setRelation('origin', $origin);
        $shipment->setRelation('destination', $dest);
        $shipment->setRelation('trackingEvents', collect());

        return $shipment;
    }

    public function test_jakarta_to_rotterdam_ocean_route_follows_maritime_lanes_without_cutting_land(): void
    {
        $shipment = $this->makeShipment('OCEAN', 'IDTPP', -6.1017, 106.8833, 'NLRTM', 51.9547, 4.0531);
        $route = $this->routeService->buildRouteForShipment($shipment);

        $this->assertEquals('OCEAN', $route['type']);
        $this->assertGreaterThan(25, count($route['all_points']), 'Ocean route must follow multi-waypoint sea lanes');

        // Must pass Singapore Strait (around 1.2N, 103.8E), Suez Canal (29.93N, 32.56E), and Gibraltar (35.95N, -5.6W)
        $coords = $route['all_points'];
        $hasSingapore = collect($coords)->contains(fn ($p) => abs($p[0] - 1.22) < 0.2 && abs($p[1] - 103.85) < 0.2);
        $hasSuez = collect($coords)->contains(fn ($p) => abs($p[0] - 29.93) < 0.2 && abs($p[1] - 32.56) < 0.2);
        $hasGibraltar = collect($coords)->contains(fn ($p) => abs($p[0] - 35.95) < 0.2 && abs($p[1] - (-5.60)) < 0.2);
        $hasFinisterre = collect($coords)->contains(fn ($p) => abs($p[0] - 43.10) < 0.2 && abs($p[1] - (-9.60)) < 0.2);

        $this->assertTrue($hasSingapore, 'Route must pass through Singapore Strait');
        $this->assertTrue($hasSuez, 'Route must pass through Suez Canal');
        $this->assertTrue($hasGibraltar, 'Route must pass through Strait of Gibraltar');
        $this->assertTrue($hasFinisterre, 'Route must round Cape Finisterre offshore');
    }

    public function test_singapore_to_los_angeles_ocean_route_crosses_pacific_continuously(): void
    {
        $shipment = $this->makeShipment('OCEAN', 'SGSIN', 1.29027, 103.851959, 'USLAX', 33.7423, -118.2612);
        $route = $this->routeService->buildRouteForShipment($shipment);

        $points = $route['all_points'];
        $this->assertGreaterThan(10, count($points));

        // Verify longitudes never jump backwards (> 40 deg step) across the antimeridian
        for ($i = 1; $i < count($points); $i++) {
            $diffLng = abs($points[$i][1] - $points[$i - 1][1]);
            $this->assertLessThan(40.0, $diffLng, "Longitude jumped abruptly between point {$i} and previous point");
        }
    }

    public function test_rotterdam_to_los_angeles_ocean_route_transits_panama_canal(): void
    {
        $shipment = $this->makeShipment('OCEAN', 'NLRTM', 51.9547, 4.0531, 'USLAX', 33.7423, -118.2612, Shipment::STATUS_DELIVERED);
        $route = $this->routeService->buildRouteForShipment($shipment);

        $coords = $route['all_points'];
        $hasPanama = collect($coords)->contains(fn ($p) => abs($p[0] - 9.22) < 0.3 && abs($p[1] - (-79.90)) < 0.3);
        $this->assertTrue($hasPanama, 'Rotterdam -> Los Angeles ocean route must transit Panama Canal');
    }

    public function test_air_route_generates_geodesic_arc_over_land(): void
    {
        $shipment = $this->makeShipment('AIR', 'SGSIN', 1.29027, 103.851959, 'DEFRA', 50.0379, 8.5622);
        $route = $this->routeService->buildRouteForShipment($shipment);

        $this->assertEquals('AIR', $route['type']);
        $this->assertCount(21, $route['all_points']);
    }
}
