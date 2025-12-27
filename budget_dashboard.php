<?php
include 'config.php';
include 'budget_calculator.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Dashboard - KBS Vario 160</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .range-card {
            border-left: 4px solid;
            transition: transform 0.3s ease;
        }
        .range-card:hover {
            transform: translateX(5px);
        }
        .range-card.rendah { border-left-color: #28a745; }
        .range-card.menengah { border-left-color: #ffc107; }
        .range-card.tinggi { border-left-color: #fd7e14; }
        .range-card.premium { border-left-color: #dc3545; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="bi bi-graph-up me-2"></i>Budget Dashboard</h1>
            <a href="admin.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Admin
            </a>
        </div>

        <?php
        $tujuan_list = ['tenaga', 'hemat', 'harian', 'suara', 'touring', 'maintenance'];
        $bagian_config = [
            'tenaga' => ['mesin', 'cvt', 'knalpot', 'kelistrikan'],
            'hemat' => ['mesin'],
            'harian' => ['sasis'],
            'suara' => ['knalpot'],
            'touring' => ['sasis'],
            'maintenance' => ['mesin']
        ];

        foreach ($tujuan_list as $tujuan):
            $ranges = calculateBudgetRanges($conn, $tujuan, $bagian_config[$tujuan]);
        ?>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-bullseye me-2"></i>
                    Tujuan: <?php echo ucfirst($tujuan); ?>
                </h4>
                <small>Bagian: <?php echo implode(', ', $bagian_config[$tujuan]); ?></small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php foreach ($ranges as $level => $range): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card range-card <?php echo $level; ?> h-100">
                            <div class="card-body">
                                <h5 class="text-capitalize"><?php echo $level; ?></h5>
                                <hr>
                                <p class="mb-2">
                                    <strong>Min:</strong> Rp <?php echo number_format($range['min']); ?>
                                </p>
                                <p class="mb-2">
                                    <strong>Max:</strong> Rp <?php echo number_format($range['max']); ?>
                                </p>
                                <p class="mb-0">
                                    <strong>Target Items:</strong> 
                                    <span class="badge bg-info"><?php echo $range['target_items']; ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <?php endforeach; ?>

        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Budget ranges dihitung otomatis berdasarkan harga upgrade di database. 
            Jika harga berubah, jalankan <code>generate_rules.php</code> untuk update aturan.
        </div>

        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-tools me-2"></i>Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="generate_rules.php" class="btn btn-primary" target="_blank">
                        <i class="bi bi-arrow-repeat me-2"></i>Generate Aturan Otomatis
                    </a>
                    <a href="test_budget_system.php" class="btn btn-warning" target="_blank">
                        <i class="bi bi-bug me-2"></i>Test Budget System
                    </a>
                    <button class="btn btn-secondary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print Dashboard
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
