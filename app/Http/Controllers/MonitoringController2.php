<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MonitoringController2 extends Controller
{
    private $baseUrl = "https://underwater1-d0471-default-rtdb.asia-southeast1.firebasedatabase.app";

    public function index()
    {
        return view('monitoring.index2');
    }

    public function getData()
    {
        // Mengambil data dari path default Laravel (/sensors/device_01) 
        // ATAU path default Arduino User (/water)
        $response = Http::get("{$this->baseUrl}/sensors/device_01.json");
        $data = $response->json();
        
        // Jika di path /sensors kosong, coba ambil dari path /water (sesuai kode Arduino User)
        if (!$data || !isset($data['current'])) {
            $responseWater = Http::get("{$this->baseUrl}/water.json");
            $dataWater = $responseWater->json();
            if ($dataWater) {
                $data['current'] = [
                    'ph' => $dataWater['ph_value'] ?? 0,
                    'turbidity' => $dataWater['ntu'] ?? 0,
                    'tds' => $dataWater['tds_value'] ?? 0,
                ];
                // Simulasi logs dari data current jika logs tidak ada
                if (!isset($data['logs'])) {
                    $data['logs'] = [
                        'latest' => [
                            'ph' => $dataWater['ph_value'] ?? 0,
                            'turbidity' => $dataWater['ntu'] ?? 0,
                            'tds' => $dataWater['tds_value'] ?? 0,
                            'timestamp' => time()
                        ]
                    ];
                }
            }
        }

        $labels = [];
        $phData = [];
        $turbidityData = [];
        $tdsData = [];

        if (isset($data['logs']) && is_array($data['logs'])) {
            $logs = array_values($data['logs']);
            $latestLogs = array_slice($logs, -10);

            foreach ($latestLogs as $log) {
                // Support both standard field names and User's Arduino field names
                $labels[] = isset($log['timestamp']) ? $log['timestamp'] . "s" : "-";
                $phData[] = $log['ph'] ?? ($log['ph_value'] ?? 0);
                $turbidityData[] = $log['turbidity'] ?? ($log['ntu'] ?? 0);
                $tdsData[] = $log['tds'] ?? ($log['tds_value'] ?? 0);
            }
        }

        return response()->json([
            'current' => $data['current'] ?? null,
            'labels' => $labels,
            'ph' => $phData,
            'turbidity' => $turbidityData,
            'tds' => $tdsData,
        ]);
    }

    public function getLogs(Request $request)
    {
        $response = Http::get("{$this->baseUrl}/sensors/device_01/logs.json");
        $logsRaw = $response->json();

        if (!$logsRaw) {
            return response()->json(['data' => [], 'total' => 0]);
        }

        // Konversi object Firebase ke array dan urutkan dari yang terbaru
        $logs = array_reverse(array_values($logsRaw));

        $page = $request->get('page', 1);
        $perPage = 5;
        $offset = ($page - 1) * $perPage;
        $paginated = array_slice($logs, $offset, $perPage);

        return response()->json([
            'data' => $paginated,
            'total' => count($logs),
            'page' => (int)$page,
            'perPage' => $perPage
        ]);
    }
}
