<?php
include 'config.php';

// ========================================
// FUNGSI BUDGET LEVEL SEDERHANA
// ========================================

function determineBudgetLevel($budget, $tujuan, $bagian_list = []) {
    if ($budget < 500000) {
        return ['level' => 'minimal', 'min' => 0, 'max' => 500000, 'target_items' => 1];
    } elseif ($budget < 1500000) {
        return ['level' => 'rendah', 'min' => 500000, 'max' => 1500000, 'target_items' => 3];
    } elseif ($budget < 3500000) {
        return ['level' => 'menengah', 'min' => 1500000, 'max' => 3500000, 'target_items' => 4];
    } elseif ($budget < 7000000) {
        return ['level' => 'tinggi', 'min' => 3500000, 'max' => 7000000, 'target_items' => 5];
    } else {
        return ['level' => 'premium', 'min' => 7000000, 'max' => 99999999, 'target_items' => 8];
    }
}

// ========================================
// FUNGSI EVALUASI KONDISI ATURAN
// ========================================

function evaluateCondition($condition, $userData) {
    if (empty($condition) || $condition == '1=1') {
        return true;
    }
    
    $condition = replaceVariables($condition, $userData);
    return safeEval($condition);
}

function replaceVariables($condition, $userData) {
    // Handle tujuan
    $tujuan = strtolower($userData['tujuan'] ?? '');
    $condition = preg_replace_callback('/tujuan=([a-z_]+)/', function($m) use ($tujuan) {
        return ($tujuan == $m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = str_replace('tujuan=""', empty($tujuan) ? 'true' : 'false', $condition);
    
    // Handle kondisi
    $kondisi = strtolower($userData['kondisi'] ?? '');
    $condition = preg_replace_callback('/kondisi=([a-z_]+)/', function($m) use ($kondisi) {
        return ($kondisi == $m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = str_replace('kondisi=""', empty($kondisi) ? 'true' : 'false', $condition);
    
    // Handle bagian (support array)
    $bagian_array = is_array($userData['bagian']) ? $userData['bagian'] : [];
    $condition = preg_replace_callback('/bagian=([a-z_]+)/', function($m) use ($bagian_array) {
        return in_array($m[1], $bagian_array) ? 'true' : 'false';
    }, $condition);
    $condition = str_replace('bagian=""', empty($bagian_array) ? 'true' : 'false', $condition);
    
    // Handle budget
    $budget = (int)($userData['budget'] ?? 0);
    $condition = preg_replace_callback('/budget>=(\d+)/', function($m) use ($budget) {
        return ($budget >= (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/budget<=(\d+)/', function($m) use ($budget) {
        return ($budget <= (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/budget>(\d+)/', function($m) use ($budget) {
        return ($budget > (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/budget<(\d+)/', function($m) use ($budget) {
        return ($budget < (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/budget=(\d+)/', function($m) use ($budget) {
        return ($budget == (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    
    // Handle mileage
    $mileage = (int)($userData['mileage'] ?? 0);
    $condition = preg_replace_callback('/mileage>=(\d+)/', function($m) use ($mileage) {
        return ($mileage >= (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/mileage<=(\d+)/', function($m) use ($mileage) {
        return ($mileage <= (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/mileage>(\d+)/', function($m) use ($mileage) {
        return ($mileage > (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    $condition = preg_replace_callback('/mileage<(\d+)/', function($m) use ($mileage) {
        return ($mileage < (int)$m[1]) ? 'true' : 'false';
    }, $condition);
    
    return $condition;
}

function safeEval($condition) {
    $condition = str_replace(' AND ', ' && ', $condition);
    $condition = str_replace(' OR ', ' || ', $condition);
    
    try {
        $result = @eval("return ($condition);");
        return $result === true;
    } catch (Exception $e) {
        return false;
    }
}

// ========================================
// FUNGSI KONVERSI PRIORITAS
// ========================================

function getPriorityOrder($prioritas) {
    switch (strtolower(trim($prioritas))) {
        case 'tinggi': return 1;
        case 'sedang': return 2;
        case 'rendah': return 3;
        default: return 4;
    }
}

// ========================================
// FUNGSI FILTER KATEGORI UNTUK SINGLE BAGIAN
// (berdasarkan nama produk, bukan kolom kategori)
// ========================================

function getKategoriWhere($bagian) {
    if (empty($bagian) || strtolower($bagian) == 'semua') {
        return '';
    }
    
    $bagian = strtolower(trim($bagian));
    $where_conditions = [];
    
    switch ($bagian) {
        case 'mesin':
            $where_conditions[] = "LOWER(nama) LIKE '%mesin%' OR LOWER(nama) LIKE '%piston%' OR LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%oli%' OR LOWER(nama) LIKE '%cylinder%' OR LOWER(nama) LIKE '%bore up%' OR LOWER(nama) LIKE '%camshaft%' OR LOWER(nama) LIKE '%porting%' OR LOWER(nama) LIKE '%filter%' OR LOWER(nama) LIKE '%koil%'";
            break;
        case 'cvt':
            $where_conditions[] = "LOWER(nama) LIKE '%cvt%' OR LOWER(nama) LIKE '%variator%' OR LOWER(nama) LIKE '%pulley%' OR LOWER(nama) LIKE '%belt%' OR LOWER(nama) LIKE '%roller%' OR LOWER(nama) LIKE '%clutch%' OR LOWER(nama) LIKE '%kopling%' OR LOWER(nama) LIKE '%v-belt%'";
            break;
        case 'knalpot':
            $where_conditions[] = "LOWER(nama) LIKE '%knalpot%' OR LOWER(nama) LIKE '%exhaust%' OR LOWER(nama) LIKE '%muffler%'";
            break;
        case 'sasis':
            $where_conditions[] = "LOWER(nama) LIKE '%shock%' OR LOWER(nama) LIKE '%suspension%' OR LOWER(nama) LIKE '%brake%' OR LOWER(nama) LIKE '%rem%' OR LOWER(nama) LIKE '%velg%' OR LOWER(nama) LIKE '%ban%'";
            break;
        case 'kelistrikan':
            $where_conditions[] = "LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%spark%' OR LOWER(nama) LIKE '%coil%' OR LOWER(nama) LIKE '%koil%' OR LOWER(nama) LIKE '%aki%' OR LOWER(nama) LIKE '%lampu%' OR LOWER(nama) LIKE '%ecu%'";
            break;
        case 'filter':
            $where_conditions[] = "LOWER(nama) LIKE '%filter%'";
            break;
        default:
            return '';
    }
    
    if (!empty($where_conditions)) {
        return 'AND (' . implode(' OR ', $where_conditions) . ')';
    }
    
    return '';
}

// ========================================
// FUNGSI FILTER KATEGORI UNTUK MULTIPLE BAGIAN
// ========================================

function getKategoriWhereMultiple($bagian_array) {
    if (empty($bagian_array)) {
        return '';
    }
    
    $all_conditions = [];
    
    foreach ($bagian_array as $bagian) {
        $bagian = strtolower(trim($bagian));
        
        switch ($bagian) {
            case 'mesin':
                $all_conditions[] = "LOWER(nama) LIKE '%mesin%' OR LOWER(nama) LIKE '%piston%' OR LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%oli%' OR LOWER(nama) LIKE '%cylinder%' OR LOWER(nama) LIKE '%bore up%' OR LOWER(nama) LIKE '%camshaft%' OR LOWER(nama) LIKE '%porting%' OR LOWER(nama) LIKE '%filter%' OR LOWER(nama) LIKE '%koil%'";
                break;
            case 'cvt':
                $all_conditions[] = "LOWER(nama) LIKE '%cvt%' OR LOWER(nama) LIKE '%variator%' OR LOWER(nama) LIKE '%pulley%' OR LOWER(nama) LIKE '%belt%' OR LOWER(nama) LIKE '%roller%' OR LOWER(nama) LIKE '%clutch%' OR LOWER(nama) LIKE '%kopling%' OR LOWER(nama) LIKE '%v-belt%'";
                break;
            case 'knalpot':
                $all_conditions[] = "LOWER(nama) LIKE '%knalpot%' OR LOWER(nama) LIKE '%exhaust%' OR LOWER(nama) LIKE '%muffler%'";
                break;
            case 'sasis':
                $all_conditions[] = "LOWER(nama) LIKE '%shock%' OR LOWER(nama) LIKE '%suspension%' OR LOWER(nama) LIKE '%brake%' OR LOWER(nama) LIKE '%rem%' OR LOWER(nama) LIKE '%velg%' OR LOWER(nama) LIKE '%ban%'";
                break;
            case 'kelistrikan':
                $all_conditions[] = "LOWER(nama) LIKE '%busi%' OR LOWER(nama) LIKE '%spark%' OR LOWER(nama) LIKE '%coil%' OR LOWER(nama) LIKE '%koil%' OR LOWER(nama) LIKE '%aki%' OR LOWER(nama) LIKE '%lampu%' OR LOWER(nama) LIKE '%ecu%'";
                break;
            case 'filter':
                $all_conditions[] = "LOWER(nama) LIKE '%filter%'";
                break;
        }
    }
    
    if (!empty($all_conditions)) {
        return 'AND (' . implode(' OR ', $all_conditions) . ')';
    }
    
    return '';
}

// ========================================
// KONFIGURASI KATEGORI (TIDAK WAJIB DIUBAH)
// ========================================

$SINGLE_CATEGORY = [
    'oli_mesin', 'oli_gardan', 'oli_shock', 'filter_udara', 'busi', 
    'knalpot', 'shock', 'kampas_rem', 'ban', 'velg', 'radiator', 
    'coolant', 'koil', 'aki', 'lampu', 'jok', 'bore_up', 'camshaft', 
    'ecu', 'porting', 'coating', 'disc_brake', 'master_rem', 'selang_rem',
    'minyak_rem', 'spion', 'grip', 'alarm', 'speedometer', 'body_carbon', 
    'swing_arm', 'baut', 'per_klep', 'per_shock', 'kipas_radiator', 
    'tutup_radiator', 'selang_radiator', 'klakson', 'octane_booster', 
    'steering_damper', 'filter_oli', 'pulley'
];

$MULTIPLE_CATEGORY = [
    'cvt_roller', 'cvt_vbelt', 'cvt_kopling', 'kabel_busi', 
    'paket_cvt', 'paket_rem', 'lainnya'
];

// ========================================
// PROSES REKOMENDASI
// ========================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tujuan = strtolower($_POST['tujuan'] ?? '');
    $budget_input = $_POST['budget'] ?? '';
    $budget = !empty($budget_input) ? (int)$budget_input : 999999999;

    $isUnlimitedBudget = ($budget >= 999999999);

    $kondisi = strtolower($_POST['kondisi'] ?? '');
    
    // Handle multiple bagian (array)
    $bagian_array = isset($_POST['bagian']) && is_array($_POST['bagian']) ? $_POST['bagian'] : [];
    $bagian_array = array_map('strtolower', array_map('trim', $bagian_array));
    
    $mileage = (int)($_POST['mileage'] ?? 0);
    
    $userData = [
        'tujuan' => $tujuan,
        'budget' => $budget,
        'kondisi' => $kondisi,
        'bagian' => $bagian_array,
        'mileage' => $mileage
    ];
    
    // Log input user
    error_log("========================================");
    error_log("📥 USER INPUT:");
    error_log("   Tujuan: $tujuan");
    error_log("   Budget: Rp " . number_format($budget));
    error_log("   Kondisi: $kondisi");
    error_log("   Bagian: " . (empty($bagian_array) ? 'Semua' : implode(', ', $bagian_array)));
    error_log("   Mileage: " . number_format($mileage) . " km");
    error_log("========================================");
    
    // Hitung budget level
    $bagian_list = !empty($bagian_array) ? $bagian_array : [];
    $budget_info = determineBudgetLevel($budget, $tujuan, $bagian_list);
    
    error_log("💰 Budget Analysis:");
    error_log("   User Budget: Rp " . number_format($budget));
    error_log("   Budget Level: {$budget_info['level']}");
    error_log("   Range: Rp " . number_format($budget_info['min']) . " - Rp " . number_format($budget_info['max']));
    error_log("   Target Items: {$budget_info['target_items']}");
    
    $rekomendasi = [];
    $total_tenaga = 0;
    $total_biaya = 0;
    $total_bbm = 0;
    $penjelasan = [];
    $processed_upgrades = [];
    $kategori_used = [];
    $budget_tersisa = $budget;

    if ($isUnlimitedBudget) {
        // Untuk unlimited budget, pakai angka besar agar tidak membatasi query yang pakai biaya
        $budget_tersisa = 999999999;
    }
    
    // ========================================
    // STRATEGI 1: CARI ATURAN YANG MATCH
    // ========================================
    
    $sql_aturan = "SELECT *, 
                   LENGTH(kondisi) as kondisi_length,
                   (CASE 
                       WHEN kondisi LIKE '%bagian=%' THEN 1 
                       ELSE 0 
                   END) as has_bagian
                   FROM aturan 
                   ORDER BY 
                       prioritas_level DESC,
                       has_bagian DESC,
                       kondisi_length DESC,
                       id ASC";
    
    $result_aturan = $conn->query($sql_aturan);
    
    if (!$result_aturan) {
        die("Error query aturan: " . $conn->error);
    }
    
    $processed_rules = [];
    
    while ($row = $result_aturan->fetch_assoc()) {
        if (in_array($row['id'], $processed_rules)) continue;
        
        if (!$isUnlimitedBudget && $budget_tersisa <= 0) {
            error_log("⚠️ Budget habis! Stopping recommendation loop.");
            break;
        }
        
        if (evaluateCondition($row['kondisi'], $userData)) {
            $processed_rules[] = $row['id'];

            // =====================================
            // PARSE AKSI BERDASARKAN KATEGORI
            // Format di DB: "kategori: busi, filter, oli_mesin"
            // =====================================
            $aksi_raw = trim($row['aksi'] ?? '');
            $kategori_from_rule = [];

            if (!empty($aksi_raw)) {
                if (preg_match('/kategori\s*:\s*(.+)/i', $aksi_raw, $m)) {
                    $kat_str = $m[1];
                    $kategori_from_rule = preg_split('/\s*,\s*/', strtolower($kat_str));
                } else {
                    // fallback: anggap isi aksi langsung daftar kategori dipisah koma
                    $kategori_from_rule = preg_split('/\s*,\s*/', strtolower($aksi_raw));
                }
            }

            foreach ($kategori_from_rule as $kat) {
                $kat = trim($kat);
                if ($kat === '') continue;
                if (!$isUnlimitedBudget && $budget_tersisa <= 0) break;

                // pastikan hanya 1 item per kategori
                if (isset($kategori_used[$kat])) continue;

                $kategori_esc = $conn->real_escape_string($kat);

                // Urutan sort tergantung tujuan
                $order_by = "priority_order ASC, biaya DESC, tenaga_ps DESC";
                if ($tujuan == 'hemat') {
                    $order_by = "priority_order ASC, bbm_persen DESC, biaya ASC";
                } elseif ($tujuan == 'tenaga') {
                    $order_by = "priority_order ASC, tenaga_ps DESC, biaya DESC";
                } elseif ($tujuan == 'harian' || $tujuan == 'maintenance') {
                    $order_by = "priority_order ASC, biaya ASC";
                }

                $budget_condition_kat = $isUnlimitedBudget ? '' : "AND biaya <= $budget_tersisa";

                $sql_best = "SELECT *, 
                            CASE prioritas 
                                WHEN 'tinggi' THEN 1
                                WHEN 'sedang' THEN 2
                                WHEN 'rendah' THEN 3
                                ELSE 4
                            END as priority_order
                            FROM upgrades
                            WHERE kategori = '$kategori_esc'
                            $budget_condition_kat
                            ORDER BY $order_by
                            LIMIT 1";

                $res_best = $conn->query($sql_best);
                if (!$res_best) {
                    error_log("❌ Query error (kategori $kat): " . $conn->error);
                    continue;
                }

                if ($best = $res_best->fetch_assoc()) {
                    // validasi budget jika bukan unlimited
                    if (!$isUnlimitedBudget && $best['biaya'] > $budget_tersisa) {
                        error_log("⚠️ Skipped {$best['nama']} [Kategori: $kat] - Over budget tersisa");
                        continue;
                    }

                    if (!in_array($best['id'], $processed_upgrades)) {
                        $rekomendasi[] = $best;
                        $processed_upgrades[] = $best['id'];
                        $kategori_used[$kat] = true;

                        $total_tenaga += $best['tenaga_ps'];
                        $total_biaya  += $best['biaya'];
                        $total_bbm    += $best['bbm_persen'];

                        if (!$isUnlimitedBudget) {
                            $budget_tersisa -= $best['biaya'];
                        }

                        error_log("✅ Selected: {$best['nama']} [Kategori: $kat] (Prioritas: {$best['prioritas']}, Biaya: Rp " . number_format($best['biaya']) . ", Budget Tersisa: Rp " . number_format($budget_tersisa) . ")");
                    }
                }
            }
            
            if (!empty($row['penjelasan'])) {
                $penjelasan[] = $row['penjelasan'];
            }
            
            if (count($rekomendasi) >= $budget_info['target_items']) break;
        }
    }
    
    // ========================================
    // STRATEGI 2: SMART FALLBACK
    // ========================================
    
    if (empty($rekomendasi) || count($rekomendasi) < $budget_info['target_items']) {
        error_log("🔄 Activating Smart Fallback...");
        
        $where_kategori = getKategoriWhereMultiple($bagian_array);
        $budget_condition = $isUnlimitedBudget ? '' : "AND biaya <= $budget_tersisa";
        
        $order_by = "priority_order ASC, biaya DESC, tenaga_ps DESC";
        
        if ($tujuan == 'hemat') {
            $order_by = "priority_order ASC, bbm_persen DESC, biaya ASC";
        } elseif ($tujuan == 'tenaga') {
            $order_by = "priority_order ASC, tenaga_ps DESC, biaya DESC";
        } elseif ($tujuan == 'harian' || $tujuan == 'maintenance') {
            $order_by = "priority_order ASC, biaya ASC";
        }
        
        $sql_fallback = "SELECT *, 
                        CASE prioritas 
                            WHEN 'tinggi' THEN 1
                            WHEN 'sedang' THEN 2
                            WHEN 'rendah' THEN 3
                            ELSE 4
                        END as priority_order
                        FROM upgrades 
                        WHERE 1=1 
                        $where_kategori 
                        $budget_condition 
                        ORDER BY $order_by
                        LIMIT 20";
        
        $result_fallback = $conn->query($sql_fallback);
        
        if ($result_fallback) {
            while ($fb = $result_fallback->fetch_assoc()) {
                if (!$isUnlimitedBudget && $budget_tersisa <= 0) {
                    error_log("⚠️ Fallback stopped - Budget habis!");
                    break;
                }
                
                if (!$isUnlimitedBudget && $fb['biaya'] > $budget_tersisa) {
                    error_log("⚠️ Fallback skipped {$fb['nama']} - Over budget tersisa");
                    continue;
                }
                
                $kategori_upgrade = $fb['kategori'] ?? 'lainnya';

                if (!isset($kategori_used[$kategori_upgrade]) && !in_array($fb['id'], $processed_upgrades)) {
                    $rekomendasi[]        = $fb;
                    $processed_upgrades[] = $fb['id'];
                    $kategori_used[$kategori_upgrade] = true;

                    $total_tenaga += $fb['tenaga_ps'];
                    $total_biaya  += $fb['biaya'];
                    $total_bbm    += $fb['bbm_persen'];

                    if (!$isUnlimitedBudget) {
                        $budget_tersisa -= $fb['biaya'];
                    }

                    error_log("🔄 Fallback: {$fb['nama']} [Kategori: $kategori_upgrade] (Prioritas: {$fb['prioritas']}, Biaya: Rp " . number_format($fb['biaya']) . ")");
                }
            }
        }
        
        if (!empty($rekomendasi)) {
            $bagian_text = empty($bagian_array) ? 'semua bagian' : implode(', ', $bagian_array);
            $penjelasan[] = "Rekomendasi smart fallback: Upgrade terbaik (prioritas tinggi) dalam budget Rp " . number_format($budget) . " untuk bagian '$bagian_text' (target {$budget_info['target_items']} items).";
        }
    }
    
    // ========================================
    // JIKA MASIH KOSONG
    // ========================================
    
    if (empty($rekomendasi)) {
        $min_budget_needed = $budget_info['min'];
        $bagian_text = empty($bagian_array) ? 'semua bagian' : implode(', ', $bagian_array);
        
        $rekomendasi = [[
            'nama' => 'Budget Tidak Mencukupi',
            'deskripsi' => "Budget Anda (Rp " . number_format($budget) . ") terlalu rendah untuk tujuan '$tujuan' pada bagian '$bagian_text'. Budget minimal yang disarankan: Rp " . number_format($min_budget_needed) . ". Saran: Tingkatkan budget atau kurangi jumlah bagian yang dipilih.",
            'biaya' => 0,
            'tenaga_ps' => 0,
            'bbm_persen' => 0,
            'pro' => '',
            'kontra' => '',
            'kategori' => 'info',
            'prioritas' => ''
        ]];
        $penjelasan[] = "Tidak ada upgrade yang sesuai dengan budget Anda untuk bagian yang dipilih. Tips: Naikkan budget minimal ke Rp " . number_format($min_budget_needed) . " atau pilih lebih sedikit bagian.";
    }
    
    // ========================================
    // SORTING FINAL
    // ========================================
    
    usort($rekomendasi, function($a, $b) {
        $priorityA = getPriorityOrder($a['prioritas'] ?? '');
        $priorityB = getPriorityOrder($b['prioritas'] ?? '');
        
        if ($priorityA != $priorityB) {
            return $priorityA - $priorityB;
        }
        
        if ($b['biaya'] != $a['biaya']) {
            return $b['biaya'] - $a['biaya'];
        }
        
        return $b['tenaga_ps'] - $a['tenaga_ps'];
    });
    
    // ========================================
    // VALIDASI FINAL (JANGAN LEBIH DARI BUDGET)
    // ========================================
    
    if ($total_biaya > $budget && $budget < 999999999) {
        error_log("⚠️ WARNING: Total biaya (Rp " . number_format($total_biaya) . ") melebihi budget (Rp " . number_format($budget) . "). Memotong rekomendasi...");
        
        $rekomendasi_filtered = [];
        $total_biaya_filtered = 0;
        $total_tenaga_filtered = 0;
        $total_bbm_filtered = 0;
        
        foreach ($rekomendasi as $rec) {
            if ($rec['nama'] == 'Budget Tidak Mencukupi') {
                continue;
            }
            
            if (($total_biaya_filtered + $rec['biaya']) <= $budget) {
                $rekomendasi_filtered[] = $rec;
                $total_biaya_filtered += $rec['biaya'];
                $total_tenaga_filtered += $rec['tenaga_ps'];
                $total_bbm_filtered += $rec['bbm_persen'];
                
                error_log("✅ Kept: {$rec['nama']} (Total: Rp " . number_format($total_biaya_filtered) . ")");
            } else {
                error_log("❌ Removed: {$rec['nama']} (Would exceed budget)");
            }
        }
        
        $rekomendasi = $rekomendasi_filtered;
        $total_biaya = $total_biaya_filtered;
        $total_tenaga = $total_tenaga_filtered;
        $total_bbm = $total_bbm_filtered;
        
        if (empty($rekomendasi)) {
            $bagian_text = empty($bagian_array) ? 'semua bagian' : implode(', ', $bagian_array);
            $rekomendasi = [[
                'nama' => 'Budget Tidak Mencukupi',
                'deskripsi' => "Tidak ada kombinasi upgrade yang sesuai dengan budget Rp " . number_format($budget) . " untuk bagian '$bagian_text'. Saran: Tingkatkan budget atau pilih lebih sedikit bagian.",
                'biaya' => 0,
                'tenaga_ps' => 0,
                'bbm_persen' => 0,
                'pro' => '',
                'kontra' => '',
                'kategori' => 'info',
                'prioritas' => ''
            ]];
            $penjelasan[] = 'Budget terlalu rendah untuk kombinasi upgrade yang direkomendasikan.';
        }
    }
    
    // ========================================
    // LOG FINAL
    // ========================================
    
    error_log("========================================");
    error_log("📊 FINAL RECOMMENDATIONS (" . count($rekomendasi) . " items):");
    error_log("💰 Budget User: Rp " . number_format($budget));
    error_log("📈 Budget Level: {$budget_info['level']}");
    error_log("🎯 Target Items: {$budget_info['target_items']}");
    error_log("🔧 Bagian Dipilih: " . (empty($bagian_array) ? 'Semua' : implode(', ', $bagian_array)));
    error_log("💸 Total Biaya: Rp " . number_format($total_biaya));
    error_log("💵 Budget Tersisa: Rp " . number_format($budget - $total_biaya));
    error_log("⚡ Total Tenaga: +{$total_tenaga} PS");
    error_log("⛽ Total BBM: " . ($total_bbm >= 0 ? '+' : '') . "{$total_bbm}%");
    error_log("----------------------------------------");
    
    foreach ($rekomendasi as $idx => $rec) {
        if ($rec['nama'] == 'Budget Tidak Mencukupi') {
            error_log(($idx + 1) . ". ⚠️ {$rec['nama']}");
        } else {
            error_log(($idx + 1) . ". {$rec['nama']} - Prioritas: {$rec['prioritas']}, Biaya: Rp " . number_format($rec['biaya']));
        }
    }
    error_log("========================================");
    
    // ========================================
    // PASS KE RESULT.PHP
    // ========================================
    
    $bagian = $bagian_array; // Untuk kompatibilitas dengan result.php
    
    include 'result.php';
    exit();
}
?>
