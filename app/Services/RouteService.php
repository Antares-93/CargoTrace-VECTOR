<?php

namespace App\Services;

use App\Models\Shipment;

class RouteService
{
    /**
     * Global Maritime Sea-Lane Nodes [lat, lng, label].
     * Every coordinate and connecting edge is strictly over navigable open ocean, straits, or canals.
     */
    protected const NODES = [
        // Indonesia & Southeast Asia
        'IDTPP_PORT'      => [-6.1017, 106.8833, 'Tanjung Priok Container Terminal, Jakarta'],
        'JAVA_WEST'       => [-5.5500, 106.8800, 'Laut Jawa (Barat)'],
        'JAVA_CENTRAL'    => [-5.9000, 110.5000, 'Laut Jawa Tengah'],
        'JAVA_EAST'       => [-6.8000, 113.0000, 'Laut Jawa Timur'],
        'LOMBOK_N'        => [-7.5000, 115.6000, 'Selat Lombok Utara'],
        'MAKASSAR_S'      => [-5.5000, 118.5000, 'Selat Makassar Selatan'],
        'SUNDA_IN'        => [-5.9500, 105.8800, 'Selat Sunda Utara'],
        'SUNDA_MID'       => [-6.2500, 105.5500, 'Selat Sunda'],
        'SUNDA_OUT'       => [-6.4500, 104.8000, 'Pintu Samudera Hindia (Selat Sunda)'],
        'IND_SOUTH_JAVA'  => [-7.5000, 104.0000, 'Samudera Hindia (Selatan Sumatera)'],
        'KARIMATA_SOUTH'  => [-4.0000, 108.6000, 'Selat Karimata Selatan'],
        'KARIMATA_MID'    => [-2.6000, 108.6500, 'Selat Karimata (Timur Belitung)'],
        'KARIMATA_NORTH'  => [-1.4000, 107.9000, 'Selat Karimata Utara'],
        'RIAU_EAST'       => [0.0000, 105.5000, 'Laut Natuna (Timur Lingga)'],
        'BINTAN_EAST'     => [1.1500, 104.8500, 'Perairan Timur Bintan'],
        'SG_STRAIT_EAST'  => [1.2800, 104.4200, 'Selat Singapura Timur (Horsburgh)'],
        'SG_STRAIT_MID'   => [1.2300, 104.0500, 'Selat Singapura'],
        'SG_OFFSHORE'     => [1.2200, 103.8500, 'Perairan Pelabuhan Singapura (PSA Anchorage)'],
        'SGSIN_PORT'      => [1.2644, 103.8200, 'Port of Singapore (PSA)'],
        'SG_STRAIT_WEST'  => [1.1600, 103.5200, 'Selat Singapura Barat (Phillip Channel)'],
        'MALACCA_1'       => [1.4500, 103.0500, 'Selat Malaka Selatan'],
        'MALACCA_2'       => [1.9500, 102.3500, 'Selat Malaka (Perairan Muar)'],
        'MALACCA_3'       => [2.6500, 101.2000, 'Selat Malaka Tengah'],
        'MALACCA_4'       => [3.5000, 100.3000, 'Selat Malaka (Utara Klang)'],
        'MALACCA_5'       => [4.5500, 99.3000, 'Selat Malaka (Perairan Perak)'],
        'MALACCA_6'       => [5.6000, 98.1000, 'Selat Malaka Utara'],
        'MALACCA_7'       => [6.1500, 96.3000, 'Laut Andaman (Utara Aceh)'],
        'ANDAMAN_EXIT'    => [6.2500, 94.5000, 'Pintu Laut Andaman (Utara Pulau Weh)'],
        'INDIAN_EAST'     => [6.1000, 92.8000, 'Samudera Hindia Timur (Selatan Nicobar)'],

        // Indian Ocean, Arabian Sea, Persian Gulf, Red Sea & Suez Canal
        'BAY_BENGAL_S'    => [5.6500, 86.0000, 'Teluk Benggala Selatan'],
        'SRI_LANKA_S'     => [5.6500, 80.5000, 'Samudera Hindia (Selatan Sri Lanka)'],
        'EIGHT_DEG_E'     => [6.8000, 76.5000, 'Laut Laccadive'],
        'EIGHT_DEG_W'     => [7.6500, 73.0000, 'Eight Degree Channel (Samudera Hindia)'],
        'ARABIAN_MID'     => [9.8000, 65.0000, 'Laut Arab Tengah'],
        'ARABIAN_N'       => [23.5000, 60.5000, 'Teluk Oman'],
        'HORMUZ'          => [26.5500, 56.5000, 'Selat Hormuz'],
        'SOCOTRA_NE'      => [13.2000, 54.5000, 'Laut Arab (Utara Pulau Socotra)'],
        'GUARD_N'         => [13.2000, 51.0000, 'Teluk Aden Timur'],
        'ADEN_MID'        => [12.5000, 46.5000, 'Teluk Aden Tengah'],
        'BAB_EL_MANDEB'   => [12.5500, 43.3200, 'Selat Bab-el-Mandeb'],
        'RED_SEA_1'       => [13.3000, 42.9000, 'Laut Merah Selatan'],
        'RED_SEA_2'       => [14.2000, 42.4500, 'Laut Merah (Barat Yaman)'],
        'RED_SEA_3'       => [15.5000, 41.6500, 'Laut Merah (Koridor Eritrea)'],
        'RED_SEA_4'       => [18.0000, 40.0000, 'Laut Merah Tengah'],
        'RED_SEA_5'       => [21.5000, 38.0000, 'Laut Merah (Lepas Pantai Jeddah)'],
        'RED_SEA_6'       => [25.0000, 35.8000, 'Laut Merah Utara'],
        'GUBAL_STRAIT'    => [27.7200, 33.8000, 'Selat Gubal (Pintu Teluk Suez)'],
        'GULF_SUEZ'       => [28.7000, 33.0500, 'Teluk Suez'],
        'EGSCA_SOUTH'     => [29.9300, 32.5600, 'Terusan Suez (Southern Convoy Anchorage, Mesir)'],
        'SUEZ_BITTER'     => [30.3500, 32.3600, 'Terusan Suez (Great Bitter Lake)'],
        'SUEZ_ISMAILIA'   => [30.5800, 32.2800, 'Terusan Suez (Ismailia)'],
        'PORT_SAID'       => [31.2600, 32.3100, 'Port Said (Pintu Utara Terusan Suez)'],

        // Cape of Good Hope & South Indian/Atlantic
        'INDIAN_SW'       => [-10.0000, 55.0000, 'Samudera Hindia Barat'],
        'MADAGASCAR_E'    => [-20.0000, 50.5000, 'Samudera Hindia (Timur Madagaskar)'],
        'MADAGASCAR_S'    => [-26.5000, 45.2000, 'Selatan Madagaskar'],
        'DURBAN_OFF'      => [-30.5000, 32.0000, 'Samudera Hindia (Lepas Pantai Durban)'],
        'AGULHAS_S'       => [-35.2000, 20.0000, 'Tanjung Agulhas (Afrika Selatan)'],
        'CAPE_TOWN_W'     => [-34.2000, 17.8000, 'Tanjung Harapan (Cape of Good Hope)'],
        'ATL_SOUTH_E'     => [-10.0000, 0.0000, 'Samudera Atlantik Selatan'],

        // Mediterranean, Gibraltar & European Atlantic
        'MED_EAST'        => [32.0000, 32.1000, 'Laut Mediterania Timur'],
        'CRETE_S'         => [34.3000, 25.0000, 'Laut Mediterania (Selatan Kreta)'],
        'IONIAN_SEA'      => [35.8000, 18.0000, 'Laut Ionia'],
        'MALTA_CHANNEL'   => [36.5000, 14.5000, 'Selat Malta (Selatan Sisilia)'],
        'SICILY_STRAIT'   => [37.2500, 11.3500, 'Selat Sisilia'],
        'SARDINIA_S'      => [37.9000, 9.0000, 'Laut Mediterania (Selatan Sardinia)'],
        'MED_WEST_1'      => [37.8000, 5.0000, 'Laut Mediterania Barat'],
        'MED_WEST_2'      => [36.8000, 0.0000, 'Laut Balearic (Lepas Pantai Alicante)'],
        'ALBORAN_SEA'     => [36.2000, -3.0000, 'Laut Alboran'],
        'GIBRALTAR'       => [35.9500, -5.6000, 'Selat Gibraltar'],
        'CADIZ_W'         => [35.9500, -6.2000, 'Teluk Cadiz (Samudera Atlantik)'],
        'ST_VINCENT_SW'   => [36.7500, -9.2500, 'Tanjung St. Vincent (Portugal)'],
        'LISBON_W'        => [38.7500, -9.7500, 'Samudera Atlantik (Barat Lisbon)'],
        'FINISTERRE_NW'   => [43.1000, -9.6000, 'Tanjung Finisterre (Spanyol)'],
        'BISCAY'          => [46.5000, -6.5000, 'Teluk Biscay'],
        'USHANT_W'        => [48.5500, -5.4500, 'Pintu Selat Inggris (Barat Ushant)'],
        'CHANNEL_W'       => [49.6500, -3.8000, 'Selat Inggris Barat'],
        'CHANNEL_MID'     => [50.2500, -1.0000, 'Selat Inggris Tengah'],
        'CHANNEL_E'       => [50.7000, 0.8000, 'Selat Inggris Timur'],
        'DOVER_STRAIT'    => [51.0500, 1.5000, 'Selat Dover'],
        'NORTH_SEA_S'     => [51.4500, 2.3500, 'Laut Utara Selatan'],
        'ROTTERDAM_APP'   => [51.9600, 3.6000, 'Pendekatan Europort Rotterdam'],
        'NLRTM_PORT'      => [51.9547, 4.0531, 'Port of Rotterdam (Maasvlakte 2)'],

        // North & Central Atlantic, Caribbean, Panama Canal
        'ATL_NE'          => [43.5000, -18.0000, 'Samudera Atlantik Timur Laut'],
        'ATL_MID_E'       => [35.5000, -25.0000, 'Samudera Atlantik Tengah (Selatan Azores)'],
        'ATL_AZORES_S'    => [34.0000, -32.0000, 'Samudera Atlantik Tengah'],
        'ATL_MID_W'       => [28.0000, -48.0000, 'Samudera Atlantik Barat'],
        'US_EAST_OFF'     => [36.5000, -73.0000, 'Samudera Atlantik Barat (Lepas Pantai AS)'],
        'MONA_N'          => [21.5000, -64.5000, 'Samudera Atlantik (Utara Karibia)'],
        'MONA_ENTRY'      => [19.2000, -67.5500, 'Pintu Utara Selat Mona'],
        'MONA_EXIT'       => [17.6000, -67.5500, 'Selat Mona (Laut Karibia)'],
        'CARIBBEAN_MID'   => [14.0000, -73.5000, 'Laut Karibia Tengah'],
        'PANAMA_ATL_APP'  => [9.6000, -79.8800, 'Pendekatan Terusan Panama (Colon)'],
        'PANAMA_GATUN'    => [9.2200, -79.9000, 'Terusan Panama (Danau Gatun)'],
        'PANAMA_CUT'      => [9.0800, -79.7200, 'Terusan Panama (Culebra Cut)'],
        'PANAMA_PAC'      => [8.9400, -79.5600, 'Terusan Panama (Balboa)'],
        'GULF_PANAMA'     => [8.6000, -79.5000, 'Teluk Panama'],

        // East Pacific & US West Coast
        'AZUERO_S'        => [6.9000, -80.9000, 'Samudera Pasifik (Selatan Semenanjung Azuero)'],
        'COIBA_S'         => [7.5000, -83.5000, 'Samudera Pasifik (Lepas Pantai Kosta Rika)'],
        'EAST_PAC_1'      => [10.5000, -89.0000, 'Samudera Pasifik Timur'],
        'EAST_PAC_2'      => [15.5000, -99.5000, 'Lepas Pantai Pasifik Meksiko'],
        'BAJA_S'          => [21.5000, -110.5000, 'Selatan Baja California'],
        'BAJA_MID'        => [26.5000, -115.5000, 'Barat Baja California'],
        'BAJA_N'          => [31.5000, -117.8000, 'Pendekatan California Selatan'],
        'CATALINA_SW'     => [33.1500, -118.8000, 'Selat Catalina Selatan'],
        'CATALINA_CH'     => [33.3500, -118.1000, 'Selat San Pedro (California)'],
        'LAX_APPROACH'    => [33.6500, -118.2600, 'San Pedro Bay (Pendekatan Port of Los Angeles)'],
        'USLAX_PORT'      => [33.7423, -118.2612, 'Port of Los Angeles (Pier 400)'],

        // South China Sea, East Asia, Australia & North Pacific
        'SCS_1'           => [2.2000, 105.0000, 'Laut Cina Selatan (Barat Anambas)'],
        'SCS_2'           => [4.5000, 105.8000, 'Laut Cina Selatan Selatan'],
        'SCS_3'           => [8.5000, 109.8000, 'Laut Cina Selatan Tengah'],
        'SCS_4'           => [13.0000, 113.0000, 'Laut Cina Selatan'],
        'SCS_5'           => [18.5000, 118.5000, 'Laut Cina Selatan Utara'],
        'BASHI_CHANNEL'   => [21.2000, 121.2000, 'Selat Luzon / Bashi Channel (Selatan Taiwan)'],
        'TAIWAN_E'        => [23.5000, 122.5000, 'Laut Filipina (Timur Taiwan)'],
        'EAST_CHINA_1'    => [26.0000, 122.8000, 'Laut Cina Timur Selatan'],
        'EAST_CHINA_2'    => [30.5000, 123.5000, 'Laut Cina Timur (Lepas Pantai Shanghai)'],
        'PHIL_SEA_N'      => [23.5000, 126.0000, 'Laut Filipina Utara'],
        'PACIFIC_NW_1'    => [30.0000, 140.0000, 'Samudera Pasifik Barat (Selatan Jepang)'],
        'PACIFIC_NW_2'    => [36.0000, 160.0000, 'Samudera Pasifik Utara'],
        'PACIFIC_IDL'     => [39.0000, 180.0000, 'Samudera Pasifik Tengah (Garis Tanggal Internasional)'],
        'PACIFIC_NE_1'    => [38.5000, -155.0000, 'Samudera Pasifik Timur Laut'],
        'PACIFIC_NE_2'    => [36.0000, -135.0000, 'Samudera Pasifik Timur'],
        'SOCAL_OFF'       => [33.5000, -121.5000, 'Lepas Pantai California'],
        'AUSTRALIA_NW'    => [-18.0000, 118.0000, 'Samudera Hindia (Barat Laut Australia)'],
        'CORAL_SEA'       => [-15.0000, 154.0000, 'Laut Koral'],
        'SYDNEY_OFF'      => [-34.0000, 152.0000, 'Laut Tasman (Lepas Pantai Sydney)'],
        'PACIFIC_EQ'      => [0.0000, 150.0000, 'Samudera Pasifik Ekuator'],
    ];

    /**
     * Navigable undirected maritime edges between open-water nodes.
     */
    protected const EDGES = [
        // Indonesia & Straits
        ['IDTPP_PORT', 'JAVA_WEST'],
        ['JAVA_WEST', 'KARIMATA_SOUTH'],
        ['JAVA_WEST', 'SUNDA_IN'],
        ['JAVA_WEST', 'JAVA_CENTRAL'],
        ['JAVA_CENTRAL', 'JAVA_EAST'],
        ['JAVA_EAST', 'LOMBOK_N'],
        ['JAVA_EAST', 'MAKASSAR_S'],
        ['LOMBOK_N', 'AUSTRALIA_NW'],
        ['SUNDA_IN', 'SUNDA_MID'],
        ['SUNDA_MID', 'SUNDA_OUT'],
        ['SUNDA_OUT', 'IND_SOUTH_JAVA'],
        ['IND_SOUTH_JAVA', 'SRI_LANKA_S'],
        ['IND_SOUTH_JAVA', 'AUSTRALIA_NW'],
        ['KARIMATA_SOUTH', 'KARIMATA_MID'],
        ['KARIMATA_MID', 'KARIMATA_NORTH'],
        ['KARIMATA_NORTH', 'RIAU_EAST'],
        ['RIAU_EAST', 'BINTAN_EAST'],
        ['BINTAN_EAST', 'SG_STRAIT_EAST'],
        ['BINTAN_EAST', 'SCS_1'],
        ['SG_STRAIT_EAST', 'SG_STRAIT_MID'],
        ['SG_STRAIT_EAST', 'SCS_1'],
        ['SG_STRAIT_MID', 'SG_OFFSHORE'],
        ['SG_OFFSHORE', 'SGSIN_PORT'],
        ['SG_OFFSHORE', 'SG_STRAIT_WEST'],
        ['SG_STRAIT_WEST', 'MALACCA_1'],
        ['MALACCA_1', 'MALACCA_2'],
        ['MALACCA_2', 'MALACCA_3'],
        ['MALACCA_3', 'MALACCA_4'],
        ['MALACCA_4', 'MALACCA_5'],
        ['MALACCA_5', 'MALACCA_6'],
        ['MALACCA_6', 'MALACCA_7'],
        ['MALACCA_7', 'ANDAMAN_EXIT'],
        ['ANDAMAN_EXIT', 'INDIAN_EAST'],

        // Indian Ocean -> Arabian Sea -> Red Sea -> Suez
        ['INDIAN_EAST', 'BAY_BENGAL_S'],
        ['BAY_BENGAL_S', 'SRI_LANKA_S'],
        ['SRI_LANKA_S', 'EIGHT_DEG_E'],
        ['EIGHT_DEG_E', 'EIGHT_DEG_W'],
        ['EIGHT_DEG_W', 'ARABIAN_MID'],
        ['ARABIAN_MID', 'SOCOTRA_NE'],
        ['ARABIAN_MID', 'ARABIAN_N'],
        ['ARABIAN_MID', 'INDIAN_SW'],
        ['ARABIAN_N', 'HORMUZ'],
        ['SOCOTRA_NE', 'GUARD_N'],
        ['GUARD_N', 'ADEN_MID'],
        ['ADEN_MID', 'BAB_EL_MANDEB'],
        ['BAB_EL_MANDEB', 'RED_SEA_1'],
        ['RED_SEA_1', 'RED_SEA_2'],
        ['RED_SEA_2', 'RED_SEA_3'],
        ['RED_SEA_3', 'RED_SEA_4'],
        ['RED_SEA_4', 'RED_SEA_5'],
        ['RED_SEA_5', 'RED_SEA_6'],
        ['RED_SEA_6', 'GUBAL_STRAIT'],
        ['GUBAL_STRAIT', 'GULF_SUEZ'],
        ['GULF_SUEZ', 'EGSCA_SOUTH'],
        ['EGSCA_SOUTH', 'SUEZ_BITTER'],
        ['SUEZ_BITTER', 'SUEZ_ISMAILIA'],
        ['SUEZ_ISMAILIA', 'PORT_SAID'],

        // Cape of Good Hope corridor
        ['INDIAN_SW', 'MADAGASCAR_E'],
        ['MADAGASCAR_E', 'MADAGASCAR_S'],
        ['MADAGASCAR_S', 'DURBAN_OFF'],
        ['DURBAN_OFF', 'AGULHAS_S'],
        ['AGULHAS_S', 'CAPE_TOWN_W'],
        ['CAPE_TOWN_W', 'ATL_SOUTH_E'],
        ['ATL_SOUTH_E', 'ATL_MID_W'],

        // Mediterranean -> Gibraltar -> Western Europe
        ['PORT_SAID', 'MED_EAST'],
        ['MED_EAST', 'CRETE_S'],
        ['CRETE_S', 'IONIAN_SEA'],
        ['IONIAN_SEA', 'MALTA_CHANNEL'],
        ['MALTA_CHANNEL', 'SICILY_STRAIT'],
        ['SICILY_STRAIT', 'SARDINIA_S'],
        ['SARDINIA_S', 'MED_WEST_1'],
        ['MED_WEST_1', 'MED_WEST_2'],
        ['MED_WEST_2', 'ALBORAN_SEA'],
        ['ALBORAN_SEA', 'GIBRALTAR'],
        ['GIBRALTAR', 'CADIZ_W'],
        ['CADIZ_W', 'ST_VINCENT_SW'],
        ['CADIZ_W', 'ATL_MID_E'],
        ['ST_VINCENT_SW', 'LISBON_W'],
        ['LISBON_W', 'FINISTERRE_NW'],
        ['FINISTERRE_NW', 'BISCAY'],
        ['BISCAY', 'USHANT_W'],
        ['BISCAY', 'ATL_NE'],
        ['USHANT_W', 'CHANNEL_W'],
        ['CHANNEL_W', 'CHANNEL_MID'],
        ['CHANNEL_MID', 'CHANNEL_E'],
        ['CHANNEL_E', 'DOVER_STRAIT'],
        ['DOVER_STRAIT', 'NORTH_SEA_S'],
        ['NORTH_SEA_S', 'ROTTERDAM_APP'],
        ['ROTTERDAM_APP', 'NLRTM_PORT'],

        // Atlantic -> Caribbean -> Panama Canal
        ['ATL_NE', 'ATL_MID_E'],
        ['ATL_MID_E', 'ATL_AZORES_S'],
        ['ATL_MID_E', 'US_EAST_OFF'],
        ['ATL_AZORES_S', 'ATL_MID_W'],
        ['ATL_MID_W', 'MONA_N'],
        ['US_EAST_OFF', 'MONA_N'],
        ['MONA_N', 'MONA_ENTRY'],
        ['MONA_ENTRY', 'MONA_EXIT'],
        ['MONA_EXIT', 'CARIBBEAN_MID'],
        ['CARIBBEAN_MID', 'PANAMA_ATL_APP'],
        ['PANAMA_ATL_APP', 'PANAMA_GATUN'],
        ['PANAMA_GATUN', 'PANAMA_CUT'],
        ['PANAMA_CUT', 'PANAMA_PAC'],
        ['PANAMA_PAC', 'GULF_PANAMA'],

        // East Pacific -> Los Angeles
        ['GULF_PANAMA', 'AZUERO_S'],
        ['AZUERO_S', 'COIBA_S'],
        ['COIBA_S', 'EAST_PAC_1'],
        ['EAST_PAC_1', 'EAST_PAC_2'],
        ['EAST_PAC_2', 'BAJA_S'],
        ['BAJA_S', 'BAJA_MID'],
        ['BAJA_MID', 'BAJA_N'],
        ['BAJA_N', 'CATALINA_SW'],
        ['BAJA_N', 'CATALINA_CH'],
        ['CATALINA_SW', 'CATALINA_CH'],
        ['CATALINA_CH', 'LAX_APPROACH'],
        ['LAX_APPROACH', 'USLAX_PORT'],

        // South China Sea & North Pacific -> Los Angeles
        ['SCS_1', 'SCS_2'],
        ['SCS_2', 'SCS_3'],
        ['SCS_3', 'SCS_4'],
        ['SCS_4', 'SCS_5'],
        ['SCS_5', 'BASHI_CHANNEL'],
        ['BASHI_CHANNEL', 'PHIL_SEA_N'],
        ['BASHI_CHANNEL', 'TAIWAN_E'],
        ['TAIWAN_E', 'EAST_CHINA_1'],
        ['EAST_CHINA_1', 'EAST_CHINA_2'],
        ['EAST_CHINA_2', 'PACIFIC_NW_1'],
        ['PHIL_SEA_N', 'PACIFIC_NW_1'],
        ['PACIFIC_NW_1', 'PACIFIC_NW_2'],
        ['PACIFIC_NW_2', 'PACIFIC_IDL'],
        ['PACIFIC_IDL', 'PACIFIC_NE_1'],
        ['PACIFIC_NE_1', 'PACIFIC_NE_2'],
        ['PACIFIC_NE_2', 'SOCAL_OFF'],
        ['SOCAL_OFF', 'CATALINA_SW'],

        // Australia / South Pacific
        ['SYDNEY_OFF', 'CORAL_SEA'],
        ['CORAL_SEA', 'PACIFIC_EQ'],
        ['PACIFIC_EQ', 'PACIFIC_NW_1'],
    ];

    /**
     * Direct location code -> graph node mapping for instant accurate port approaches.
     */
    protected const PORT_NODE_MAP = [
        'IDTPP' => 'IDTPP_PORT',
        'SGSIN' => 'SG_OFFSHORE',
        'EGSCA' => 'EGSCA_SOUTH',
        'NLRTM' => 'NLRTM_PORT',
        'USLAX' => 'USLAX_PORT',
    ];

    /**
     * Build complete route payload (completed_route, remaining_route, all_points, current_position)
     * strictly obeying transport mode rules:
     * - OCEAN / MULTIMODAL: Open-water maritime corridors only (never crosses land).
     * - AIR: Geodesic great-circle arc (flies over land & ocean).
     * - ROAD: Direct overland path via tracking events.
     */
    public function buildRouteForShipment(Shipment $shipment): array
    {
        $originLat = (float) ($shipment->origin->latitude ?? -6.1017);
        $originLng = (float) ($shipment->origin->longitude ?? 106.8833);
        $destLat = (float) ($shipment->destination->latitude ?? 51.9547);
        $destLng = (float) ($shipment->destination->longitude ?? 4.0531);

        $mode = strtoupper($shipment->transport_mode ?? 'OCEAN');

        if ($mode === 'AIR') {
            return $this->buildAirRoute($shipment, $originLat, $originLng, $destLat, $destLng);
        }

        if ($mode === 'ROAD') {
            return $this->buildRoadRoute($shipment, $originLat, $originLng, $destLat, $destLng);
        }

        return $this->buildOceanRoute($shipment, $originLat, $originLng, $destLat, $destLng);
    }

    /**
     * Build default corridor lines for the Admin/Operator Overview Map.
     */
    public function getOverviewCorridors(): array
    {
        $seaNodeIds = $this->chainDijkstra(['IDTPP_PORT', 'SG_OFFSHORE', 'NLRTM_PORT']);
        $suezIdx = array_search('EGSCA_SOUTH', $seaNodeIds, true);
        if ($suezIdx === false) {
            $suezIdx = (int) floor(count($seaNodeIds) / 2);
        }

        $completedSea = array_map(
            fn (string $id) => [self::NODES[$id][0], self::NODES[$id][1]],
            array_slice($seaNodeIds, 0, $suezIdx + 1)
        );
        $remainingSea = array_map(
            fn (string $id) => [self::NODES[$id][0], self::NODES[$id][1]],
            array_slice($seaNodeIds, $suezIdx)
        );

        // Air geodesic route (Singapore Changi -> Frankfurt)
        $airPoints = $this->generateGreatCirclePoints(1.3644, 103.9915, 50.0379, 8.5622, 18);

        return [
            'completed_sea' => $completedSea,
            'remaining_sea' => $remainingSea,
            'air_route' => $airPoints,
        ];
    }

    /**
     * Build Ocean / Maritime route strictly over navigable water & canals.
     */
    protected function buildOceanRoute(
        Shipment $shipment,
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng
    ): array {
        $startNode = $this->resolveNodeForLocation($shipment->origin?->code, $originLat, $originLng);
        $endNode = $this->resolveNodeForLocation($shipment->destination?->code, $destLat, $destLng);

        $waypoints = [$startNode];

        // Include intermediate tracking event port/canal stops so route respects recorded transshipment hubs
        if ($shipment->relationLoaded('trackingEvents') || $shipment->trackingEvents->isNotEmpty()) {
            foreach ($shipment->trackingEvents as $ev) {
                if ($ev->location) {
                    $evNode = $this->resolveNodeForLocation(
                        $ev->location->code,
                        (float) $ev->location->latitude,
                        (float) $ev->location->longitude
                    );
                    if ($evNode !== end($waypoints) && $evNode !== $endNode) {
                        $waypoints[] = $evNode;
                    }
                }
            }
        }

        // Standard Southeast Asia <-> Europe liner corridor calls at Singapore Transshipment Hub
        if (
            (($startNode === 'IDTPP_PORT' && $endNode === 'NLRTM_PORT') || ($startNode === 'NLRTM_PORT' && $endNode === 'IDTPP_PORT'))
            && !in_array('SG_OFFSHORE', $waypoints, true)
        ) {
            array_splice($waypoints, 1, 0, ['SG_OFFSHORE']);
        }

        $waypoints[] = $endNode;
        $nodeIds = $this->chainDijkstra($waypoints);

        // Construct coordinate sequence: [originPort, ...seaNodes, destPort]
        $rawPoints = [];
        $nodeNames = [];

        $firstCoord = [self::NODES[$nodeIds[0]][0], self::NODES[$nodeIds[0]][1]];
        if ($this->haversineKm($originLat, $originLng, $firstCoord[0], $firstCoord[1]) > 1.0) {
            $rawPoints[] = [$originLat, $originLng];
            $nodeNames[] = $shipment->origin?->name ?? 'Pelabuhan Asal';
        }

        foreach ($nodeIds as $id) {
            $rawPoints[] = [self::NODES[$id][0], self::NODES[$id][1]];
            $nodeNames[] = self::NODES[$id][2];
        }

        $lastCoord = end($rawPoints);
        if ($this->haversineKm($destLat, $destLng, $lastCoord[0], $lastCoord[1]) > 1.0) {
            $rawPoints[] = [$destLat, $destLng];
            $nodeNames[] = $shipment->destination?->name ?? 'Pelabuhan Tujuan';
        }

        // Unwrap longitudes smoothly across +/-180 International Date Line (e.g., Singapore <-> Los Angeles)
        $points = $this->unwrapLongitudes($rawPoints);

        // Determine split index / progress along the sea lane
        $split = $this->determineVesselProgress($shipment, $nodeIds, $points, $nodeNames);

        return [
            'type' => $shipment->transport_mode ?? 'OCEAN',
            'current_lat' => $split['lat'],
            'current_lng' => $split['lng'],
            'display_lat' => $split['lat'],
            'display_lng' => $this->normalizeLongitude($split['lng']),
            'current_location_name' => $split['location_name'],
            'completed_route' => $split['completed'],
            'remaining_route' => $split['remaining'],
            'all_points' => $points,
        ];
    }

    /**
     * Build Air Express great-circle route (aircraft fly directly over landmasses).
     */
    protected function buildAirRoute(
        Shipment $shipment,
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng
    ): array {
        $rawPoints = $this->generateGreatCirclePoints($originLat, $originLng, $destLat, $destLng, 20);
        $points = $this->unwrapLongitudes($rawPoints);

        $progress = $this->getProgressRatio($shipment);
        $split = $this->splitPolylineAtRatio($points, $progress);

        $locationName = match ($shipment->status) {
            Shipment::STATUS_DELIVERED => ($shipment->destination?->name ?? 'Bandara Tujuan') . ' (Sudah Mendarat)',
            Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED => ($shipment->origin?->name ?? 'Bandara Asal') . ' (Persiapan Muat)',
            default => 'Koridor Udara Internasional (Dalam Penerbangan ADS-B)',
        };

        return [
            'type' => 'AIR',
            'current_lat' => $split['lat'],
            'current_lng' => $split['lng'],
            'display_lat' => $split['lat'],
            'display_lng' => $this->normalizeLongitude($split['lng']),
            'current_location_name' => $locationName,
            'completed_route' => $split['completed'],
            'remaining_route' => $split['remaining'],
            'all_points' => $points,
        ];
    }

    /**
     * Build Road route via tracking events.
     */
    protected function buildRoadRoute(
        Shipment $shipment,
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng
    ): array {
        $rawPoints = [[$originLat, $originLng]];
        foreach ($shipment->trackingEvents as $ev) {
            if ($ev->latitude !== null && $ev->longitude !== null) {
                $rawPoints[] = [(float) $ev->latitude, (float) $ev->longitude];
            }
        }
        $rawPoints[] = [$destLat, $destLng];

        $points = $this->unwrapLongitudes($rawPoints);
        $split = $this->splitPolylineAtRatio($points, $this->getProgressRatio($shipment));

        return [
            'type' => 'ROAD',
            'current_lat' => $split['lat'],
            'current_lng' => $split['lng'],
            'display_lat' => $split['lat'],
            'display_lng' => $this->normalizeLongitude($split['lng']),
            'current_location_name' => $shipment->latestTrackingEvent?->location?->name ?? 'Koridor Darat',
            'completed_route' => $split['completed'],
            'remaining_route' => $split['remaining'],
            'all_points' => $points,
        ];
    }

    /**
     * Determine exact split point along the sea-lane polyline for a vessel.
     */
    protected function determineVesselProgress(
        Shipment $shipment,
        array $nodeIds,
        array $points,
        array $nodeNames
    ): array {
        // 1. Delivered or Created/Booked boundary states
        if ($shipment->status === Shipment::STATUS_DELIVERED) {
            $end = end($points);
            return [
                'lat' => $end[0],
                'lng' => $end[1],
                'location_name' => ($shipment->destination?->name ?? 'Pelabuhan Tujuan') . ' (Tiba & Selesai)',
                'completed' => $points,
                'remaining' => [$end],
            ];
        }

        if (in_array($shipment->status, [Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED], true)) {
            $start = $points[0];
            return [
                'lat' => $start[0],
                'lng' => $start[1],
                'location_name' => ($shipment->origin?->name ?? 'Pelabuhan Asal') . ' (Persiapan Berangkat)',
                'completed' => [$start],
                'remaining' => $points,
            ];
        }

        // 2. If shipment is anchored at Suez Canal (e.g. AT-2026-B8910) and route passes EGSCA_SOUTH
        $suezPos = array_search('EGSCA_SOUTH', $nodeIds, true);
        if ($suezPos !== false && ($shipment->shipment_number === 'AT-2026-B8910' || $shipment->latestTrackingEvent?->location?->code === 'EGSCA')) {
            $offset = count($points) - count($nodeIds);
            // Offset accounts for optional prepended origin point (before nodeIds[0])
            $firstNodeLat = self::NODES[$nodeIds[0]][0];
            $firstNodeLng = self::NODES[$nodeIds[0]][1];
            $hasPrependedOrigin = $this->haversineKm($points[0][0], $points[0][1], $firstNodeLat, $firstNodeLng) > 1.0;
            $idx = $suezPos + ($hasPrependedOrigin ? 1 : 0);

            return [
                'lat' => $points[$idx][0],
                'lng' => $points[$idx][1],
                'location_name' => self::NODES['EGSCA_SOUTH'][2],
                'completed' => array_slice($points, 0, $idx + 1),
                'remaining' => array_slice($points, $idx),
            ];
        }

        // 3. If Berthed at destination
        if ($shipment->status === Shipment::STATUS_BERTHED && $shipment->current_stage >= $shipment->total_stages) {
            $end = end($points);
            return [
                'lat' => $end[0],
                'lng' => $end[1],
                'location_name' => ($shipment->destination?->name ?? 'Pelabuhan Tujuan') . ' (Sandar di Dermaga)',
                'completed' => $points,
                'remaining' => [$end],
            ];
        }

        // 4. Otherwise interpolate along open-water route at progress ratio
        $ratio = $this->getProgressRatio($shipment);
        $split = $this->splitPolylineAtRatio($points, $ratio);

        // Nearest maritime label
        $bestName = 'Koridor Laut Terbuka';
        $bestDist = PHP_FLOAT_MAX;
        foreach ($points as $i => $pt) {
            $d = $this->haversineKm($split['lat'], $this->normalizeLongitude($split['lng']), $pt[0], $this->normalizeLongitude($pt[1]));
            if ($d < $bestDist) {
                $bestDist = $d;
                $bestName = $nodeNames[$i] ?? $bestName;
            }
        }

        return [
            'lat' => $split['lat'],
            'lng' => $split['lng'],
            'location_name' => $bestName,
            'completed' => $split['completed'],
            'remaining' => $split['remaining'],
        ];
    }

    /**
     * Resolve location code or coordinates to the closest maritime graph node.
     */
    protected function resolveNodeForLocation(?string $code, float $lat, float $lng): string
    {
        if ($code && isset(self::PORT_NODE_MAP[strtoupper($code)])) {
            return self::PORT_NODE_MAP[strtoupper($code)];
        }

        $closestNode = 'SG_OFFSHORE';
        $minDist = PHP_FLOAT_MAX;

        foreach (self::NODES as $id => $coord) {
            $d = $this->haversineKm($lat, $lng, $coord[0], $coord[1]);
            if ($d < $minDist) {
                $minDist = $d;
                $closestNode = $id;
            }
        }

        return $closestNode;
    }

    /**
     * Chain multiple Dijkstra sea legs without duplicating junction nodes.
     */
    protected function chainDijkstra(array $waypoints): array
    {
        if (count($waypoints) < 2) {
            return $waypoints;
        }

        $combined = [];
        for ($i = 0; $i < count($waypoints) - 1; $i++) {
            $leg = $this->dijkstra($waypoints[$i], $waypoints[$i + 1]);
            if ($i > 0 && !empty($leg)) {
                array_shift($leg);
            }
            foreach ($leg as $node) {
                $combined[] = $node;
            }
        }

        return $combined;
    }

    /**
     * Shortest maritime path using Dijkstra's algorithm on the Sea-Lane Graph.
     */
    protected function dijkstra(string $start, string $end): array
    {
        if ($start === $end) {
            return [$start];
        }

        $adj = [];
        foreach (self::EDGES as [$u, $v]) {
            $dist = $this->haversineKm(
                self::NODES[$u][0],
                self::NODES[$u][1],
                self::NODES[$v][0],
                self::NODES[$v][1]
            );
            $adj[$u][$v] = $dist;
            $adj[$v][$u] = $dist;
        }

        $distMap = [];
        $prev = [];
        $visited = [];

        foreach (array_keys(self::NODES) as $node) {
            $distMap[$node] = PHP_FLOAT_MAX;
        }
        $distMap[$start] = 0.0;

        $queue = [$start => 0.0];

        while (!empty($queue)) {
            asort($queue);
            $u = array_key_first($queue);
            unset($queue[$u]);

            if (isset($visited[$u])) {
                continue;
            }
            $visited[$u] = true;

            if ($u === $end) {
                break;
            }

            foreach ($adj[$u] ?? [] as $v => $weight) {
                if (isset($visited[$v])) {
                    continue;
                }
                $alt = $distMap[$u] + $weight;
                if ($alt < $distMap[$v]) {
                    $distMap[$v] = $alt;
                    $prev[$v] = $u;
                    $queue[$v] = $alt;
                }
            }
        }

        $path = [];
        $curr = $end;
        while (isset($curr)) {
            array_unshift($path, $curr);
            if ($curr === $start) {
                break;
            }
            $curr = $prev[$curr] ?? null;
        }

        if (empty($path) || $path[0] !== $start) {
            return [$start, $end];
        }

        return $path;
    }

    /**
     * Generate smooth Great Circle (Geodesic) waypoints between two coordinates for aircraft.
     */
    protected function generateGreatCirclePoints(float $lat1, float $lng1, float $lat2, float $lng2, int $segments = 20): array
    {
        $phi1 = deg2rad($lat1);
        $lam1 = deg2rad($lng1);
        $phi2 = deg2rad($lat2);
        $lam2 = deg2rad($lng2);

        $dPhi = $phi2 - $phi1;
        $dLam = $lam2 - $lam1;

        $a = sin($dPhi / 2) ** 2 + cos($phi1) * cos($phi2) * sin($dLam / 2) ** 2;
        $delta = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        if ($delta < 0.0001) {
            return [[$lat1, $lng1], [$lat2, $lng2]];
        }

        $points = [];
        for ($i = 0; $i <= $segments; $i++) {
            $f = $i / $segments;
            $A = sin((1 - $f) * $delta) / sin($delta);
            $B = sin($f * $delta) / sin($delta);

            $x = $A * cos($phi1) * cos($lam1) + $B * cos($phi2) * cos($lam2);
            $y = $A * cos($phi1) * sin($lam1) + $B * cos($phi2) * sin($lam2);
            $z = $A * sin($phi1) + $B * sin($phi2);

            $lat = rad2deg(atan2($z, sqrt($x * $x + $y * $y)));
            $lng = rad2deg(atan2($y, $x));

            $points[] = [round($lat, 4), round($lng, 4)];
        }

        return $points;
    }

    /**
     * Unwrap longitudes across the +/-180 antimeridian so Leaflet polylines never jump backwards across the globe.
     */
    protected function unwrapLongitudes(array $points): array
    {
        if (empty($points)) {
            return [];
        }

        $unwrapped = [$points[0]];
        for ($i = 1; $i < count($points); $i++) {
            $prevLng = $unwrapped[$i - 1][1];
            $lng = $points[$i][1];

            while ($lng - $prevLng > 180.0) {
                $lng -= 360.0;
            }
            while ($lng - $prevLng < -180.0) {
                $lng += 360.0;
            }

            $unwrapped[] = [$points[$i][0], round($lng, 4)];
        }

        return $unwrapped;
    }

    /**
     * Split a polyline at distance ratio [0..1] into completed and remaining arrays.
     */
    protected function splitPolylineAtRatio(array $points, float $ratio): array
    {
        if (count($points) < 2) {
            $pt = $points[0] ?? [0.0, 0.0];
            return [
                'lat' => $pt[0],
                'lng' => $pt[1],
                'completed' => $points,
                'remaining' => $points,
            ];
        }

        $ratio = max(0.0, min(1.0, $ratio));
        if ($ratio <= 0.0) {
            return [
                'lat' => $points[0][0],
                'lng' => $points[0][1],
                'completed' => [$points[0]],
                'remaining' => $points,
            ];
        }
        if ($ratio >= 1.0) {
            $last = end($points);
            return [
                'lat' => $last[0],
                'lng' => $last[1],
                'completed' => $points,
                'remaining' => [$last],
            ];
        }

        $cumDist = [0.0];
        $total = 0.0;
        for ($i = 1; $i < count($points); $i++) {
            $total += $this->haversineKm($points[$i - 1][0], $points[$i - 1][1], $points[$i][0], $points[$i][1]);
            $cumDist[] = $total;
        }

        if ($total <= 0.0) {
            return [
                'lat' => $points[0][0],
                'lng' => $points[0][1],
                'completed' => [$points[0]],
                'remaining' => $points,
            ];
        }

        $targetDist = $total * $ratio;
        for ($i = 1; $i < count($points); $i++) {
            if ($cumDist[$i] >= $targetDist) {
                $segLen = $cumDist[$i] - $cumDist[$i - 1];
                $t = $segLen > 0.0 ? ($targetDist - $cumDist[$i - 1]) / $segLen : 0.0;

                $lat = round($points[$i - 1][0] + $t * ($points[$i][0] - $points[$i - 1][0]), 4);
                $lng = round($points[$i - 1][1] + $t * ($points[$i][1] - $points[$i - 1][1]), 4);
                $splitPt = [$lat, $lng];

                $completed = array_slice($points, 0, $i);
                $completed[] = $splitPt;

                $remaining = array_merge([$splitPt], array_slice($points, $i));

                return [
                    'lat' => $lat,
                    'lng' => $lng,
                    'completed' => $completed,
                    'remaining' => $remaining,
                ];
            }
        }

        $last = end($points);
        return [
            'lat' => $last[0],
            'lng' => $last[1],
            'completed' => $points,
            'remaining' => [$last],
        ];
    }

    /**
     * Estimate progress [0..1] from shipment status and stage.
     */
    protected function getProgressRatio(Shipment $shipment): float
    {
        return match ($shipment->status) {
            Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED => 0.0,
            Shipment::STATUS_PICKED_UP => 0.12,
            Shipment::STATUS_BERTHED => 0.92,
            Shipment::STATUS_DELIVERED => 1.0,
            default => max(0.20, min(0.85, (($shipment->current_stage ?? 2) - 0.35) / max(1, (int) ($shipment->total_stages ?? 4)))),
        };
    }

    /**
     * Great-circle distance in kilometers.
     */
    protected function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earthRadius * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));
    }

    /**
     * Normalize longitude back into [-180, 180] for human-readable GPS display.
     */
    protected function normalizeLongitude(float $lng): float
    {
        while ($lng > 180.0) {
            $lng -= 360.0;
        }
        while ($lng < -180.0) {
            $lng += 360.0;
        }
        return round($lng, 4);
    }
}
