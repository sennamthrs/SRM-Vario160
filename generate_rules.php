<?php
// ========================================
// FILE: generate_rules.php
// Auto-generate aturan berdasarkan harga upgrade di database
// ========================================

include 'config.php';
include 'budget_calculator.php';

echo "🤖 Auto-Generating Rules...\n\n";

// ========================================
// KONFIGURASI TUJUAN & BAGIAN
// ========================================

$tujuan_config = [
    'tenaga' => [
        'bagian' => ['mesin', 'cvt', 'knalpot', 'kelistrikan'],
        'prioritas' => 8,
        'kondisi_tambahan' => 'kondisi=standar'
    ],
    'hemat' => [
        'bagian' => ['mesin'],
        'prioritas' => 7,
        'kondisi_tambahan' => 'kondisi=standar'
    ],
    'harian' => [
        'bagian' => ['sasis'],
        'prioritas' => 7,
        'kondisi_tambahan' => 'kondisi=standar'
    ],
    'suara' => [
        'bagian' => ['knalpot'],
        'prioritas' => 6,
        'kondisi_tambahan' => 'kondisi=standar'
    ],
    'touring' => [
        'bagian' => ['sasis'],
        'prioritas' => 6,
        'kondisi_tambahan' => 'kondisi=standar'
    ],
    'maintenance' => [
        'bagian' => ['mesin'],
        'prioritas' => 5,
        'kondisi_tambahan' => 'kondisi=standar'
    ]
];

$all_sql = [];

// ========================================
// GENERATE ATURAN UNTUK SETIAP TUJUAN
// ========================================

foreach ($tujuan_config as $tujuan => $config) {
    echo "=== Generating rules for: $tujuan ===\n";
    
    $ranges = calculateBudgetRanges($conn, $tujuan, $config['bagian']);
    
    foreach ($ranges as $level => $range) {
        // Skip jika range tidak valid
        if ($range['min'] >= $range['max']) {
            echo "⚠️ Skipping $tujuan - $level (invalid range)\n";
            continue;
        }
        
        // Build kondisi
        $kondisi = "tujuan=$tujuan";
        if (!empty($config['kondisi_tambahan'])) {
            $kondisi .= " AND {$config['kondisi_tambahan']}";
        }
        $kondisi .= " AND budget>={$range['min']} AND budget<{$range['max']}";
        
        // Get recommended upgrades
        $where_conditions = [];
        
        if (!empty($config['bagian'])) {
            $bagian_filters = [];
            foreach ($config['bagian'] as $bagian) {
                switch ($bagian) {
                    case 'mesin':
                        $bagian_filters[] = "LOWER(nama) LIKE '%mesin%' OR LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%oli%' OR LOWER(nama) LIKE '%filter%' OR LOWER(nama) LIKE '%koil%' OR LOWER(nama) LIKE '%bore up%' OR LOWER(nama) LIKE '%camshaft%'";
                        break;
                    case 'cvt':
                        $bagian_filters[] = "LOWER(nama) LIKE '%cvt%' OR LOWER(nama) LIKE '%roller%' OR LOWER(nama) LIKE '%belt%' OR LOWER(nama) LIKE '%kopling%'";
                        break;
                    case 'knalpot':
                        $bagian_filters[] = "LOWER(nama) LIKE '%knalpot%'";
                        break;
                    case 'sasis':
                        $bagian_filters[] = "LOWER(nama) LIKE '%shock%' OR LOWER(nama) LIKE '%rem%' OR LOWER(nama) LIKE '%ban%' OR LOWER(nama) LIKE '%velg%'";
                        break;
                    case 'kelistrikan':
                        $bagian_filters[] = "LOWER(nama) LIKE '%koil%' OR LOWER(nama) LIKE '%aki%' OR LOWER(nama) LIKE '%ecu%'";
                        break;
                }
            }
            if (!empty($bagian_filters)) {
                $where_conditions[] = '(' . implode(' OR ', $bagian_filters) . ')';
            }
        }
        
        $where_conditions[] = "biaya <= {$range['max']}";
        $where_conditions[] = "prioritas IN ('tinggi', 'sedang')";
        
        $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
        
        // Query upgrades
        $sql_upgrades = "SELECT nama FROM upgrades $where_sql 
                        ORDER BY 
                            CASE prioritas WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END,
                            biaya DESC 
                        LIMIT {$range['target_items']}";
        
        $result_upgrades = $conn->query($sql_upgrades);
        
        $upgrade_names = [];
        while ($row = $result_upgrades->fetch_assoc()) {
            $upgrade_names[] = $row['nama'];
        }
        
        if (empty($upgrade_names)) {
            echo "⚠️ No upgrades found for $tujuan - $level\n";
            continue;
        }
        
        // Build aksi
        $aksi = 'rekomendasikan ' . implode(', ', $upgrade_names);
        
        // Build penjelasan
        $penjelasan = "Upgrade $tujuan level $level: Budget Rp " . number_format($range['min']) . " - Rp " . number_format($range['max']) . ". Target {$range['target_items']} items untuk hasil optimal. Fokus: " . implode(', ', $config['bagian']) . ".";
        
        // Build kategori
        $kategori = strtoupper($tujuan) . '_' . strtoupper($level) . '_AUTO';
        
        // Generate SQL
        $sql = "INSERT INTO aturan (kondisi, aksi, penjelasan, prioritas_level, kategori) VALUES\n";
        $sql .= "('" . $conn->real_escape_string($kondisi) . "', ";
        $sql .= "'" . $conn->real_escape_string($aksi) . "', ";
        $sql .= "'" . $conn->real_escape_string($penjelasan) . "', ";
        $sql .= "{$config['prioritas']}, ";
        $sql .= "'" . $conn->real_escape_string($kategori) . "');";
        
        $all_sql[] = $sql;
        
        echo "✅ Generated: $tujuan - $level (Budget: Rp " . number_format($range['min']) . " - Rp " . number_format($range['max']) . ")\n";
        echo "   Upgrades: " . implode(', ', array_slice($upgrade_names, 0, 3)) . (count($upgrade_names) > 3 ? '...' : '') . "\n";
    }
    
    echo "\n";
}

// ========================================
// SAVE TO FILE
// ========================================

$output_file = 'aturan_auto_generated.sql';
$sql_content = "-- ========================================\n";
$sql_content .= "-- AUTO-GENERATED RULES\n";
$sql_content .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sql_content .= "-- Total Rules: " . count($all_sql) . "\n";
$sql_content .= "-- ========================================\n\n";
$sql_content .= "-- Backup existing rules\n";
$sql_content .= "CREATE TABLE IF NOT EXISTS aturan_backup_" . date('Ymd_His') . " AS SELECT * FROM aturan;\n\n";
$sql_content .= "-- Delete old auto-generated rules\n";
$sql_content .= "DELETE FROM aturan WHERE kategori LIKE '%_AUTO';\n\n";
$sql_content .= "-- Insert new rules\n";
$sql_content .= implode("\n\n", $all_sql);

file_put_contents($output_file, $sql_content);

echo "========================================\n";
echo "✅ Generated " . count($all_sql) . " rules!\n";
echo "📄 Saved to: $output_file\n";
echo "========================================\n\n";

echo "🚀 Next Steps:\n";
echo "1. Review the generated SQL file: $output_file\n";
echo "2. Import to database: mysql -u root -p kbs_vario < $output_file\n";
echo "3. Test the system with various budget inputs\n";
echo "4. Adjust prices in 'upgrades' table if needed\n";
echo "5. Re-run this script to regenerate rules\n";

?>
