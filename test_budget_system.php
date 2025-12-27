<?php
// ========================================
// FILE: test_budget_system.php
// Test budget calculator dengan berbagai skenario
// ========================================

include 'config.php';
include 'budget_calculator.php';

echo "🧪 Testing Budget System...\n\n";

// ========================================
// TEST CASES
// ========================================

$test_cases = [
    [
        'name' => 'Tenaga - Budget Rendah',
        'tujuan' => 'tenaga',
        'budget' => 800000,
        'bagian' => ['mesin', 'cvt', 'knalpot']
    ],
    [
        'name' => 'Tenaga - Budget Menengah',
        'tujuan' => 'tenaga',
        'budget' => 2500000,
        'bagian' => ['mesin', 'cvt', 'knalpot']
    ],
    [
        'name' => 'Tenaga - Budget Tinggi',
        'tujuan' => 'tenaga',
        'budget' => 5000000,
        'bagian' => ['mesin', 'cvt', 'knalpot']
    ],
    [
        'name' => 'Hemat - Budget Rendah',
        'tujuan' => 'hemat',
        'budget' => 500000,
        'bagian' => ['mesin']
    ],
    [
        'name' => 'Harian - Budget Menengah',
        'tujuan' => 'harian',
        'budget' => 2000000,
        'bagian' => ['sasis']
    ],
    [
        'name' => 'Budget Sangat Rendah',
        'tujuan' => 'tenaga',
        'budget' => 100000,
        'bagian' => ['mesin']
    ],
    [
        'name' => 'Budget Unlimited',
        'tujuan' => 'tenaga',
        'budget' => 999999999,
        'bagian' => ['mesin', 'cvt', 'knalpot']
    ]
];

foreach ($test_cases as $idx => $test) {
    echo "========================================\n";
    echo "Test #" . ($idx + 1) . ": {$test['name']}\n";
    echo "========================================\n";
    echo "Tujuan: {$test['tujuan']}\n";
    echo "Budget: Rp " . number_format($test['budget']) . "\n";
    echo "Bagian: " . implode(', ', $test['bagian']) . "\n\n";
    
    // Calculate budget ranges
    $ranges = calculateBudgetRanges($conn, $test['tujuan'], $test['bagian']);
    
    echo "Budget Ranges:\n";
    foreach ($ranges as $level => $range) {
        echo "  - $level: Rp " . number_format($range['min']) . " - Rp " . number_format($range['max']) . " (target: {$range['target_items']} items)\n";
    }
    echo "\n";
    
    // Determine user's budget level
    $budget_info = determineBudgetLevel($test['budget'], $test['tujuan'], $test['bagian']);
    
    echo "User Budget Level: {$budget_info['level']}\n";
    echo "Range: Rp " . number_format($budget_info['min']) . " - Rp " . number_format($budget_info['max']) . "\n";
    echo "Target Items: {$budget_info['target_items']}\n\n";
    
    // Get recommended upgrades
    $where_conditions = [];
    
    if (!empty($test['bagian'])) {
        $bagian_filters = [];
        foreach ($test['bagian'] as $bagian) {
            switch ($bagian) {
                case 'mesin':
                    $bagian_filters[] = "LOWER(nama) LIKE '%mesin%' OR LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%oli%' OR LOWER(nama) LIKE '%filter%' OR LOWER(nama) LIKE '%koil%'";
                    break;
                case 'cvt':
                    $bagian_filters[] = "LOWER(nama) LIKE '%cvt%' OR LOWER(nama) LIKE '%roller%' OR LOWER(nama) LIKE '%belt%'";
                    break;
                case 'knalpot':
                    $bagian_filters[] = "LOWER(nama) LIKE '%knalpot%'";
                    break;
                case 'sasis':
                    $bagian_filters[] = "LOWER(nama) LIKE '%shock%' OR LOWER(nama) LIKE '%rem%' OR LOWER(nama) LIKE '%ban%'";
                    break;
            }
        }
        if (!empty($bagian_filters)) {
            $where_conditions[] = '(' . implode(' OR ', $bagian_filters) . ')';
        }
    }
    
    $where_conditions[] = "biaya <= {$test['budget']}";
    $where_conditions[] = "prioritas IN ('tinggi', 'sedang')";
    
    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
    
    $sql = "SELECT nama, biaya, prioritas FROM upgrades $where_sql 
            ORDER BY 
                CASE prioritas WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END,
                biaya DESC 
            LIMIT {$budget_info['target_items']}";
    
    $result = $conn->query($sql);
    
    echo "Recommended Upgrades:\n";
    $total = 0;
    $count = 0;
    while ($row = $result->fetch_assoc()) {
        $count++;
        $total += $row['biaya'];
        echo "  $count. {$row['nama']} - Rp " . number_format($row['biaya']) . " (Prioritas: {$row['prioritas']})\n";
    }
    
    echo "\nTotal Biaya: Rp " . number_format($total) . "\n";
    echo "Budget Tersisa: Rp " . number_format($test['budget'] - $total) . "\n";
    
    if ($total > $test['budget']) {
        echo "⚠️ WARNING: Total melebihi budget!\n";
    } elseif ($count < $budget_info['target_items']) {
        echo "⚠️ WARNING: Tidak cukup upgrade dalam budget!\n";
    } else {
        echo "✅ OK: Rekomendasi sesuai budget dan target items\n";
    }
    
    echo "\n";
}

echo "========================================\n";
echo "✅ Testing Complete!\n";
echo "========================================\n";

?>
