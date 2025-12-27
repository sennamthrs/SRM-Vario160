<?php
// ========================================
// FILE: budget_calculator.php
// Fungsi untuk kalkulasi budget range otomatis
// ========================================

/**
 * Hitung budget range berdasarkan harga upgrade di database
 */
function calculateBudgetRanges($conn, $tujuan, $bagian_list = []) {
    $where_conditions = [];
    
    // Filter berdasarkan bagian (jika ada)
    if (!empty($bagian_list)) {
        $bagian_filters = [];
        foreach ($bagian_list as $bagian) {
            switch (strtolower($bagian)) {
                case 'mesin':
                    $bagian_filters[] = "LOWER(nama) LIKE '%mesin%' OR LOWER(nama) LIKE '%piston%' OR LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%oli%' OR LOWER(nama) LIKE '%bore up%' OR LOWER(nama) LIKE '%camshaft%' OR LOWER(nama) LIKE '%filter%' OR LOWER(nama) LIKE '%koil%'";
                    break;
                case 'cvt':
                    $bagian_filters[] = "LOWER(nama) LIKE '%cvt%' OR LOWER(nama) LIKE '%roller%' OR LOWER(nama) LIKE '%belt%' OR LOWER(nama) LIKE '%kopling%' OR LOWER(nama) LIKE '%pulley%'";
                    break;
                case 'knalpot':
                    $bagian_filters[] = "LOWER(nama) LIKE '%knalpot%' OR LOWER(nama) LIKE '%exhaust%'";
                    break;
                case 'sasis':
                    $bagian_filters[] = "LOWER(nama) LIKE '%shock%' OR LOWER(nama) LIKE '%rem%' OR LOWER(nama) LIKE '%ban%' OR LOWER(nama) LIKE '%velg%'";
                    break;
                case 'kelistrikan':
                    $bagian_filters[] = "LOWER(nama) LIKE '%koil%' OR LOWER(nama) LIKE '%aki%' OR LOWER(nama) LIKE '%lampu%' OR LOWER(nama) LIKE '%ecu%'";
                    break;
                case 'filter':
                    $bagian_filters[] = "LOWER(nama) LIKE '%filter%'";
                    break;
            }
        }
        
        if (!empty($bagian_filters)) {
            $where_conditions[] = '(' . implode(' OR ', $bagian_filters) . ')';
        }
    }
    
    // Filter berdasarkan prioritas
    $where_conditions[] = "prioritas IN ('tinggi', 'sedang')";
    
    $where_sql = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    // Query harga upgrade
    $sql = "SELECT biaya FROM upgrades $where_sql ORDER BY biaya ASC";
    $result = $conn->query($sql);
    
    if (!$result) {
        error_log("❌ Error query budget calculator: " . $conn->error);
        return getDefaultBudgetRanges();
    }
    
    $harga_list = [];
    while ($row = $result->fetch_assoc()) {
        $harga_list[] = (int)$row['biaya'];
    }
    
    if (empty($harga_list)) {
        error_log("⚠️ No upgrades found for tujuan: $tujuan");
        return getDefaultBudgetRanges();
    }
    
    // Hitung statistik harga
    $min_harga = min($harga_list);
    $max_harga = max($harga_list);
    
    // Hitung percentile
    $p25 = calculatePercentile($harga_list, 25);
    $p50 = calculatePercentile($harga_list, 50);
    $p75 = calculatePercentile($harga_list, 75);
    
    // Generate budget ranges
    $ranges = [
        'rendah' => [
            'min' => $min_harga,
            'max' => $p25 * 3,
            'target_items' => 3
        ],
        'menengah' => [
            'min' => $p25 * 3,
            'max' => $p50 * 4,
            'target_items' => 4
        ],
        'tinggi' => [
            'min' => $p50 * 4,
            'max' => $p75 * 5,
            'target_items' => 5
        ],
        'premium' => [
            'min' => $p75 * 5,
            'max' => 99999999,
            'target_items' => 8
        ]
    ];
    
    // Round ke kelipatan 100.000
    foreach ($ranges as $key => &$range) {
        $range['min'] = roundToNearest($range['min'], 100000);
        $range['max'] = roundToNearest($range['max'], 100000);
    }
    
    return $ranges;
}

/**
 * Hitung percentile dari array angka
 */
function calculatePercentile($arr, $percentile) {
    sort($arr);
    $count = count($arr);
    $index = ($percentile / 100) * ($count - 1);
    
    $lower = floor($index);
    $upper = ceil($index);
    
    if ($lower == $upper) {
        return $arr[$lower];
    }
    
    $weight = $index - $lower;
    return $arr[$lower] * (1 - $weight) + $arr[$upper] * $weight;
}

/**
 * Round ke kelipatan tertentu
 */
function roundToNearest($number, $nearest) {
    return round($number / $nearest) * $nearest;
}

/**
 * Default budget ranges (fallback)
 */
function getDefaultBudgetRanges() {
    return [
        'rendah' => ['min' => 300000, 'max' => 1500000, 'target_items' => 3],
        'menengah' => ['min' => 1500000, 'max' => 3500000, 'target_items' => 4],
        'tinggi' => ['min' => 3500000, 'max' => 7000000, 'target_items' => 5],
        'premium' => ['min' => 7000000, 'max' => 99999999, 'target_items' => 8]
    ];
}

/**
 * Tentukan level budget user berdasarkan input
 */
function determineBudgetLevel($budget, $tujuan, $bagian_list = []) {
    global $conn;
    
    $ranges = calculateBudgetRanges($conn, $tujuan, $bagian_list);
    
    foreach ($ranges as $level => $range) {
        if ($budget >= $range['min'] && $budget < $range['max']) {
            return [
                'level' => $level,
                'min' => $range['min'],
                'max' => $range['max'],
                'target_items' => $range['target_items']
            ];
        }
    }
    
    // Fallback: budget sangat rendah
    return [
        'level' => 'minimal',
        'min' => 0,
        'max' => $ranges['rendah']['min'],
        'target_items' => 1
    ];
}

/**
 * Cache budget ranges untuk performa
 */
$BUDGET_CACHE = [];

function getBudgetRange($tujuan, $bagian_list = []) {
    global $BUDGET_CACHE, $conn;
    
    $cache_key = $tujuan . '_' . implode('_', $bagian_list);
    
    if (isset($BUDGET_CACHE[$cache_key])) {
        return $BUDGET_CACHE[$cache_key];
    }
    
    $ranges = calculateBudgetRanges($conn, $tujuan, $bagian_list);
    $BUDGET_CACHE[$cache_key] = $ranges;
    
    return $ranges;
}
?>
