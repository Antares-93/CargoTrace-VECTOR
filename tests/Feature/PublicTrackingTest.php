<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $carrier = Carrier::create([
            'code' => 'MSK',
            'name' => 'Maersk Line',
            'contact_email' => 'ops@maersk.com',
            'contact_phone' => '+45 33 63 33 63',
            'is_active' => true,
        ]);

        $origin = Location::create([
            'code' => 'IDTPP',
            'name' => 'Port of Tanjung Priok',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1017,
            'longitude' => 106.8833,
        ]);

        $destination = Location::create([
            'code' => 'NLRTM',
            'name' => 'Port of Rotterdam',
            'type' => 'PORT',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9547,
            'longitude' => 4.0531,
        ]);

        $this->shipment = Shipment::create([
            'shipment_number' => 'AT-2026-B8910',
            'customer_id' => $user->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'status' => 'IN_TRANSIT',
            'transport_mode' => 'OCEAN',
            'vessel_or_flight' => 'Maersk Mc-Kinney Moller',
            'current_lat' => 29.93,
            'current_lng' => 32.56,
            'expected_departure' => now()->subDays(5),
            'actual_departure' => now()->subDays(5),
            'expected_arrival' => now()->addDays(3),
            'estimated_arrival' => now()->addDays(3),
            'delay_status' => 'ON_TIME',
            'delay_hours' => 0,
            'consignee_name' => 'PT Samudera Logistik Mitra',
        ]);
    }

    public function test_guest_can_access_public_tracking_page_without_login(): void
    {
        $response = $this->get('/track/AT-2026-B8910');
        $response->assertStatus(200);
        $response->assertSee('AT-2026-B8910');
    }

    public function test_guest_can_track_consignment_api_without_login(): void
    {
        $response = $this->getJson('/api/public/track/AT-2026-B8910');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'shipment' => [
                'shipment_number' => 'AT-2026-B8910',
                'transport_mode' => 'OCEAN',
                'status' => 'IN_TRANSIT',
                'carrier' => [
                    'code' => 'MSK',
                ],
                'origin' => [
                    'code' => 'IDTPP',
                ],
                'destination' => [
                    'code' => 'NLRTM',
                ],
            ]
        ]);

        $response->assertJsonStructure([
            'success',
            'shipment' => [
                'id',
                'shipment_number',
                'transport_mode',
                'status',
                'route' => [
                    'current_lat',
                    'current_lng',
                    'completed_route',
                    'remaining_route',
                    'all_points',
                ],
                'milestones',
                'origin',
                'destination',
            ]
        ]);
    }

    public function test_public_track_returns_404_when_consignment_not_found(): void
    {
        $response = $this->getJson('/api/public/track/INVALID-RESI-9999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'suggestions',
        ]);
    }

    public function test_empty_search_query_returns_400(): void
    {
        $response = $this->getJson('/api/public/track');

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
        ]);
    }
}
