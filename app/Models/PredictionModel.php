<?php

namespace App\Models;

use CodeIgniter\Model;

class PredictionModel extends Model
{
    protected $table = 'predictions';
    protected $primaryKey = 'id_prediction';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'material_type',
        'warehouse',
        'note',
        'maintenance_type',
        'target_period',
        'periode_n',
        'prediction_result',
        'mad_error',
        'created_at',
        'updated_at',
    ];

    public function getPredictionData()
    {
        $db = \Config\Database::connect();

        // Ambil data historis distribusi material DC
        $historicalData = $db->table('distribution')
            ->select("DATE_FORMAT(distribution.created_at, '%Y-%m') as month, COUNT(*) as total")
            ->join('materials', 'materials.id_material = distribution.id_material')
            ->where('materials.material_type', 'DC')
            ->where('distribution.status', 'DISETUJUI')
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->get()
            ->getResultArray();

        // Hitung total material DC yang INSTOK
        $totalInstok = $db->table('materials')
            ->where('material_type', 'DC')
            ->where('category', 'INSTOK')
            ->countAllResults();

        // Target 65% dari INSTOK
        $targetDistribution = ceil($totalInstok * 0.65);

        // Variasi n untuk evaluasi MAD (sesuai Bab 3)
        // - n=3 -> dihitung
        // - n=6 -> dihitung
        // - n=9 -> dihitung
        // - n=12 -> hanya proyeksi (MAD tidak dihitung)
        $n = 3;
        $withMad = ($n !== 12);
        $predictions = $this->calculateSMA($historicalData, $n, $withMad);

        return [
            'total_instok' => $totalInstok,
            'target_distribution' => $targetDistribution,
            'historical' => $historicalData,
            'prediction' => $predictions,
            'method' => 'SMA+MAD'
        ];
    }

    private function calculateSMA($historicalData, $period = 3, bool $withMad = false)
    {
        $predictions = [];
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Ambil data historis
        $historicalValues = array_column($historicalData, 'total');

        // Handle kasus ketika data historis kosong
        if (empty($historicalValues)) {
            $currentMonth = (int)date('m');
            for ($i = 1; $i <= 12; $i++) {
                $month = ($currentMonth + $i) > 12 ? ($currentMonth + $i - 12) : ($currentMonth + $i);
                $predictions[] = [
                    'month' => $monthNames[$month],
                    'predicted_amount' => 0,
                    'confidence_score' => 70.0, // default confidence
                    'probability' => 0.7
                ];
            }
            return $predictions;
        }

        // Hitung rata-rata bergerak
        $sma = [];
        for ($i = 0; $i < count($historicalValues); $i++) {
            if ($i >= ($period - 1)) {
                $sum = 0;
                for ($j = 0; $j < $period; $sum += $historicalValues[$i - $j], $j++);
                $sma[] = $sum / $period;
            }
        }

        // Handle kasus ketika tidak ada cukup data untuk SMA
        if (empty($sma)) {
            $avgValue = array_sum($historicalValues) / count($historicalValues);
            $sma[] = $avgValue;
        }

        // Hitung error metrics
        $mse = 0;
        $count = 0;
        $mad = 0;
        for ($i = $period - 1; $i < count($historicalValues); $i++) {
            if (isset($sma[$i - ($period - 1)])) {
                $error = $historicalValues[$i] - $sma[$i - ($period - 1)];
                $mse += $error * $error;
                if ($withMad) {
                    $mad += abs($error);
                }
                $count++;
            }
        }

        // Hindari division by zero
        $mse = $count > 0 ? $mse / $count : 0;
        $rmse = sqrt($mse);

        // MAD (Mean Absolute Deviation) jika diizinkan
        $mad = ($withMad && $count > 0) ? ($mad / $count) : null;

        // Generate predictions
        $currentMonth = (int)date('m');
        $lastValue = end($historicalValues) ?: 0;
        $lastSMA = end($sma) ?: 0;

        for ($i = 1; $i <= 12; $i++) {
            $month = ($currentMonth + $i) > 12 ? ($currentMonth + $i - 12) : ($currentMonth + $i);

            $predictedValue = $lastSMA > 0 ? ceil($lastSMA) : 0;

            // Avoid division by zero in confidence calculation
            $confidence = $lastValue > 0
                ? max(0, min(100, 100 - ($rmse / $lastValue * 100)))
                : 70.0; // default confidence when no historical data

            $predictions[] = [
                'month' => $monthNames[$month],
                'predicted_amount' => $predictedValue,
                'confidence_score' => $confidence,
                'probability' => $confidence / 100,
                'mad_value' => $mad,
                'window_n' => $period
            ];
        }

        return $predictions;
    }
}
