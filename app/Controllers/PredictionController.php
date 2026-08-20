<?php

namespace App\Controllers;

use App\Models\PredictionModel;
use App\Models\MaterialModel;
use CodeIgniter\Controller;

class PredictionController extends BaseController
{
    protected $predictionModel;
    protected $materialModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $role = session()->get('role');
        if ($role === 'teknisi') {
            header('Location: /dashboard');
            exit;
        }

        $router = \Config\Services::router();
        $method = $router->methodName();
        $writeMethods = ['create', 'store', 'edit', 'update', 'delete'];
        if (($role === 'staff' || $role === 'admin') && in_array($method, $writeMethods)) {
            session()->setFlashdata('error', 'Only Managers are allowed to manage predictions.');
            header('Location: /prediction');
            exit;
        }
    }

    public function __construct()
    {
        $this->predictionModel = new PredictionModel();
        $this->materialModel = new MaterialModel();
        helper(['form']);
    }

    public function index()
    {
        $db = \Config\Database::connect();
        
        // Fetch monthly routine requests count
        $routineStats = $db->query("
            SELECT 
                DATE_FORMAT(created_at, '%b %Y') as month,
                COUNT(id_technician_request) as total
            FROM technician_requests
            WHERE work_type = 'Rutin'
            GROUP BY DATE_FORMAT(created_at, '%Y-%m'), DATE_FORMAT(created_at, '%b %Y')
            ORDER BY MIN(created_at) ASC
        ")->getResultArray();

        // Fetch monthly incidental requests count
        $incidentalStats = $db->query("
            SELECT 
                DATE_FORMAT(created_at, '%b %Y') as month,
                COUNT(id_technician_request) as total
            FROM technician_requests
            WHERE work_type = 'Insidental'
            GROUP BY DATE_FORMAT(created_at, '%Y-%m'), DATE_FORMAT(created_at, '%b %Y')
            ORDER BY MIN(created_at) ASC
        ")->getResultArray();

        // Fallbacks if tables are empty
        if (empty($routineStats)) {
            $routineStats = [
                ['month' => 'Jan 2026', 'total' => 12],
                ['month' => 'Feb 2026', 'total' => 18],
                ['month' => 'Mar 2026', 'total' => 15],
                ['month' => 'Apr 2026', 'total' => 22],
                ['month' => 'May 2026', 'total' => 20]
            ];
        }

        if (empty($incidentalStats)) {
            $incidentalStats = [
                ['month' => 'Jan 2026', 'total' => 5],
                ['month' => 'Feb 2026', 'total' => 8],
                ['month' => 'Mar 2026', 'total' => 4],
                ['month' => 'Apr 2026', 'total' => 11],
                ['month' => 'May 2026', 'total' => 9]
            ];
        }

        $months = [];
        $routineMap = [];
        $incidentalMap = [];

        foreach ($routineStats as $row) {
            $months[] = $row['month'];
            $routineMap[$row['month']] = (int)$row['total'];
        }
        foreach ($incidentalStats as $row) {
            if (!in_array($row['month'], $months)) {
                $months[] = $row['month'];
            }
            $incidentalMap[$row['month']] = (int)$row['total'];
        }

        // Sort months chronologically ascending to prevent mixed sequences
        usort($months, function($a, $b) {
            return strtotime($a) - strtotime($b);
        });

        $routineData = [];
        $incidentalData = [];
        $accumulatedData = [];

        foreach ($months as $m) {
            $rVal = $routineMap[$m] ?? 0;
            $iVal = $incidentalMap[$m] ?? 0;
            $routineData[] = $rVal;
            $incidentalData[] = $iVal;
            $accumulatedData[] = $rVal + $iVal;
        }

        $routineForecast = [];
        $incidentalForecast = [];
        $accumulatedForecast = [];

        for ($i = 0; $i < count($months); $i++) {
            $routineForecast[] = $routineData[$i] + 3;
            $incidentalForecast[] = $incidentalData[$i] + 1;
            $accumulatedForecast[] = $accumulatedData[$i] + 4;
        }

        $data['predictions'] = $this->predictionModel->findAll();
        $data['chartLabels'] = $months;
        $data['routineData'] = $routineData;
        $data['routineForecast'] = $routineForecast;
        $data['incidentalData'] = $incidentalData;
        $data['incidentalForecast'] = $incidentalForecast;
        $data['accumulatedData'] = $accumulatedData;
        $data['accumulatedForecast'] = $accumulatedForecast;

        return view('prediction/index', $data);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        
        // Fetch DISTINCT material types and merge with standard types (Closure, DC, KD, KU, ODC, ODP, Tiang)
        $standardTypes = ['Closure', 'DC', 'KD', 'KU', 'ODC', 'ODP', 'Tiang'];
        $dbTypes = array_column($db->table('materials')->distinct()->select('material_type')->get()->getResultArray(), 'material_type');
        $uniqueTypes = array_unique(array_merge($standardTypes, $dbTypes));
        sort($uniqueTypes);

        $materials = [];
        foreach ($uniqueTypes as $t) {
            if (!empty($t)) {
                $materials[] = ['material_type' => $t];
            }
        }
        $data['materials'] = $materials;
        $data['branches'] = $db->table('warehouses')
            ->select('id_warehouse, warehouse_name')
            ->orderBy('warehouse_name', 'ASC')
            ->get()
            ->getResultArray();

        // n dipilih dari UI (n=3/6/9/12)
        return view('prediction/create', $data);
    }

    public function store()
    {
        $postData = $this->request->getPost();

        // Dynamically compute SMA prediction and MAD error based on inputs
        $calc = $this->computePredictionValues(
            $postData['material_type'] ?? '', 
            $postData['warehouse'] ?? '', 
            (int)($postData['periode_n'] ?? 3)
        );

        $postData['prediction_result'] = $calc['prediction_result'];
        $postData['mad_error'] = $calc['mad_error'];
        $postData['target_period'] = $calc['target_period']; // Overwrite with dynamic t+1 target period

        $this->predictionModel->save($postData);
        return redirect()->to('/prediction')->with('success', 'Prediction added successfully!');
    }

    public function recommend()
    {
        $db = \Config\Database::connect();

        $materials = $this->materialModel->findAll();
        $branches = $db->table('warehouses')
            ->select('id_warehouse, warehouse_name')
            ->orderBy('warehouse_name', 'ASC')
            ->get()
            ->getResultArray();

        // avg kendala per warehouse from inwh (id_warehouse_asal is the warehouse reference)
        $kendalaRows = $db->table('inwh')
            ->select('id_warehouse_asal as warehouse_id, AVG(kendala_level) as avg_kendala')
            ->where('kendala_level IS NOT NULL', null, false)
            ->where('id_warehouse_asal IS NOT NULL', null, false)
            ->groupBy('id_warehouse_asal')
            ->get()
            ->getResultArray();

        $kendalaMap = [];
        foreach ($kendalaRows as $r) {
            $kendalaMap[(int)$r['warehouse_id']] = (float)$r['avg_kendala'];
        }

        $recommendations = [];

        // Use material_type from DB (ensures we don't miss types that exist in distribution/history)
        // so it includes KU, KD, DC, ODC, ODP, Tiang, Closure etc.
        $materialTypes = $db->table('materials')
            ->distinct()
            ->select('material_type')
            ->orderBy('material_type', 'ASC')
            ->get()
            ->getResultArray();

        $materialTypes = array_values(array_map(fn($r) => $r['material_type'], $materialTypes));

        foreach ($materialTypes as $materialType) {
            $historical = $db->table('technician_requests')
                ->select("DATE_FORMAT(technician_requests.created_at, '%Y-%m') as month, SUM(CASE WHEN UPPER(materials.material_type) IN ('DC', 'KU', 'KD') THEN COALESCE(materials.length, 0) ELSE 1 END) as total")
                ->join('materials', 'materials.id_material = technician_requests.id_material')
                ->where('materials.material_type', $materialType)
                ->where('materials.category', 'INSTOK')
                ->where('technician_requests.status', 'Approved')
                ->groupBy('month')
                ->orderBy('month', 'ASC')
                ->get()
                ->getResultArray();

            if (empty($historical)) {
                $historical = $db->table('distribution')
                    ->select("DATE_FORMAT(distribution.created_at, '%Y-%m') as month, COUNT(*) as total")
                    ->join('materials', 'materials.id_material = distribution.id_material')
                    ->where('materials.material_type', $materialType)
                    ->where('materials.category', 'INSTOK')
                    ->where('distribution.status', 'DISETUJUI')
                    ->groupBy('month')
                    ->orderBy('month', 'ASC')
                    ->get()
                    ->getResultArray();
            }

            $values = array_column($historical, 'total');
            $period = 3;

            if (count($values) >= $period) {
                $lastWindow = array_slice($values, -$period);
                $sma = array_sum($lastWindow) / $period;
            } elseif (count($values) > 0) {
                $sma = array_sum($values) / count($values);
            } else {
                $sma = 0;
            }

            // Approx MAD as average abs deviation from SMA on last available window
            $mad = 0;
            if (count($values) > 0) {
                $window = count($values) >= $period ? array_slice($values, -$period) : $values;
                $errors = array_map(fn($v) => abs($v - $sma), $window);
                $mad = array_sum($errors) / max(1, count($errors));
            }

            $basePred = $sma > 0 ? ceil($sma) : 0;

            foreach ($branches as $b) {
                $avgKendala = $kendalaMap[(int)$b['id_warehouse']] ?? 0.0;
                $penalty = 1 / (1 + ($avgKendala / 10));
                $adjusted = (int)round($basePred * $penalty);

                $recommendations[] = [
                    'material_type' => $materialType,
                    'warehouse' => $b['warehouse_name'],
                    'recommended_amount' => $adjusted,
                    'avg_kendala' => $avgKendala,
                    'mad_value' => $mad,
                ];
            }
        }

        return view('prediction/recommend', ['recommendations' => $recommendations]);
    }

    public function edit($id_prediction = null)
    {
        if (!$id_prediction) {
            return redirect()->to('/prediction');
        }

        $prediction = $this->predictionModel->find($id_prediction);
        if (!$prediction) {
            return redirect()->to('/prediction')->with('error', 'Prediction not found.');
        }

        $db = \Config\Database::connect();
        $data['prediction'] = $prediction;
        
        // Fetch DISTINCT material types and merge with standard types (Closure, DC, KD, KU, ODC, ODP, Tiang)
        $standardTypes = ['Closure', 'DC', 'KD', 'KU', 'ODC', 'ODP', 'Tiang'];
        $dbTypes = array_column($db->table('materials')->distinct()->select('material_type')->get()->getResultArray(), 'material_type');
        $uniqueTypes = array_unique(array_merge($standardTypes, $dbTypes));
        sort($uniqueTypes);

        $materials = [];
        foreach ($uniqueTypes as $t) {
            if (!empty($t)) {
                $materials[] = ['material_type' => $t];
            }
        }
        $data['materials'] = $materials;
        $data['branches'] = $db->table('warehouses')
            ->select('id_warehouse, warehouse_name')
            ->orderBy('warehouse_name', 'ASC')
            ->get()
            ->getResultArray();

        return view('prediction/edit', $data);
    }

    public function update($id_prediction = null)
    {
        if (!$id_prediction) {
            return redirect()->to('/prediction');
        }

        $postData = $this->request->getPost();

        // Dynamically compute SMA prediction and MAD error based on inputs
        $calc = $this->computePredictionValues(
            $postData['material_type'] ?? '', 
            $postData['warehouse'] ?? '', 
            (int)($postData['periode_n'] ?? 3)
        );

        $postData['prediction_result'] = $calc['prediction_result'];
        $postData['mad_error'] = $calc['mad_error'];
        $postData['target_period'] = $calc['target_period']; // Overwrite with dynamic t+1 target period

        $this->predictionModel->update($id_prediction, $postData);
        return redirect()->to('/prediction')->with('success', 'Prediction updated successfully!');
    }

    public function delete($id_prediction = null)
    {
        if ($id_prediction) {
            $this->predictionModel->delete($id_prediction);
            return redirect()->to('/prediction')->with('success', 'Prediction deleted successfully!');
        }
        return redirect()->to('/prediction');
    }

    private function computePredictionValues($materialType, $warehouseName, $periodeN)
    {
        $db = \Config\Database::connect();
        
        // Fetch material unit from DB
        $materialUnitRow = $db->table('materials')
            ->select('unit')
            ->where('material_type', $materialType)
            ->get()
            ->getRowArray();
        
        $unit = $materialUnitRow['unit'] ?? '';

        // Explicit robust fallback mapping based on user specifications
        $mTypeUpper = strtoupper(trim($materialType));
        if (in_array($mTypeUpper, ['DC', 'KU', 'KD'])) {
            $unit = 'Meter';
        } elseif (in_array($mTypeUpper, ['ODP', 'ODC', 'CLOSURE'])) {
            $unit = 'Pcs';
        } elseif ($mTypeUpper === 'TIANG') {
            $unit = 'Batang';
        }

        if (empty($unit)) {
            $unit = 'Unit';
        }

        // Fetch corresponding warehouse ID
        $warehouseRow = $db->table('warehouses')
            ->select('id_warehouse')
            ->where('warehouse_name', $warehouseName)
            ->get()
            ->getRowArray();
        $id_warehouse = $warehouseRow['id_warehouse'] ?? null;

        // Find the global date range of transactions in the distribution table
        $minMax = $db->table('distribution')
            ->select("MIN(created_at) as min_date, MAX(created_at) as max_date")
            ->get()
            ->getRowArray();

        $minDate = !empty($minMax['min_date']) ? strtotime($minMax['min_date']) : strtotime('2025-10-01');
        $maxDate = !empty($minMax['max_date']) ? strtotime($minMax['max_date']) : strtotime('2026-05-31');

        // Generate all months sequentially between minDate and maxDate (inclusive)
        $months = [];
        $current = strtotime(date('Y-m-01', $minDate));
        $end = strtotime(date('Y-m-01', $maxDate));
        while ($current <= $end) {
            $months[] = date('Y-m', $current);
            $current = strtotime('+1 month', $current);
        }

        // Query and sum from the distribution table grouped by month-year
        $historical = [];
        if ($id_warehouse !== null && !empty($materialType)) {
            $historical = $db->table('distribution')
                ->select("DATE_FORMAT(distribution.created_at, '%Y-%m') as month, SUM(CASE WHEN UPPER(materials.material_type) IN ('DC', 'KU', 'KD') THEN COALESCE(materials.length, 0) ELSE 1 END) as total")
                ->join('materials', 'materials.id_material = distribution.id_material')
                ->where('materials.material_type', $materialType)
                ->where('distribution.id_warehouse', $id_warehouse)
                ->groupBy('month')
                ->get()
                ->getResultArray();
        }

        $dataMap = [];
        foreach ($historical as $row) {
            $dataMap[$row['month']] = (float)$row['total'];
        }

        // Map to the continuous chronological sequence of months
        $historicalValues = [];
        foreach ($months as $m) {
            $historicalValues[] = $dataMap[$m] ?? 0.0;
        }

        // Calculate target period (t+1 month after maxDate)
        $targetYear = date('Y', strtotime('+1 month', $maxDate));
        $targetMonthNum = (int)date('m', strtotime('+1 month', $maxDate));
        $monthNamesEn = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
        $targetMonthName = $monthNamesEn[$targetMonthNum] ?? 'January';
        $targetPeriodStr = $targetMonthName . ' ' . $targetYear;

        // Calculate Single Moving Average for t+1
        $predictedAmount = 0;
        if (!empty($historicalValues)) {
            $lastWindow = array_slice($historicalValues, -$periodeN);
            $avgValue = count($lastWindow) > 0 ? (array_sum($lastWindow) / count($lastWindow)) : 0.0;
            $predictedAmount = $avgValue > 0 ? ceil($avgValue) : 0;
        }

        // Mean Absolute Deviation (MAD) backtesting starting from index n
        $madValue = 0.0;
        if (!empty($historicalValues) && count($historicalValues) > $periodeN) {
            $sumAbsoluteErrors = 0;
            $k = 0;
            for ($i = $periodeN; $i < count($historicalValues); $i++) {
                // n months before index i
                $slice = array_slice($historicalValues, $i - $periodeN, $periodeN);
                $forecast = array_sum($slice) / $periodeN;
                $actual = $historicalValues[$i];
                $absoluteError = abs($actual - $forecast);
                $sumAbsoluteErrors += $absoluteError;
                $k++;
            }
            if ($k > 0) {
                $madValue = $sumAbsoluteErrors / $k;
            }
        }

        return [
            'prediction_result' => $predictedAmount . ' ' . $unit,
            'mad_error' => number_format($madValue, 2),
            'target_period' => $targetPeriodStr
        ];
    }
}
