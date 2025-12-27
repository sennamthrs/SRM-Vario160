<?php
include 'config.php';

// Fungsi untuk deskripsi tujuan modifikasi
function getTujuanDesc($tujuan) {
    $tujuan = strtolower(trim($tujuan));
    
    $descriptions = [
        'tenaga' => 'Peningkatan tenaga & performa (cocok untuk balap atau street)',
        'hemat' => 'Hemat BBM & efisiensi (ramah lingkungan)',
        'suara' => 'Suara knalpot sporty & estetika (fokus tampilan & sound)',
        'harian' => 'Penggunaan harian & kenyamanan (maintenance dasar sehari-hari)',
        'maintenance' => 'Perawatan & perbaikan (fokus servis rutin & pencegahan)',
        'touring' => 'Perjalanan jauh & kestabilan (untuk jarak tempuh panjang)',
    ];
    
    return $descriptions[$tujuan] ?? 'Umum (tidak spesifik, rekomendasi dasar)';
}

// Ambil variabel dari process.php
$tujuan = $tujuan ?? 'Umum';
$kondisi = $kondisi ?? 'Standar';

// ✅ HANDLE MULTIPLE BAGIAN
$bagian_array = is_array($bagian) ? $bagian : (empty($bagian) ? [] : [$bagian]);
$bagian_text = empty($bagian_array) ? 'Semua Bagian' : implode(', ', array_map('ucfirst', $bagian_array));

$mileage = $mileage ?? 0;
$budget = $budget ?? 999999999;
$total_tenaga = $total_tenaga ?? 0;
$total_biaya = $total_biaya ?? 0;
$total_bbm = $total_bbm ?? 0;
$rekomendasi = $rekomendasi ?? [];
$penjelasan = $penjelasan ?? [];

// Hitung budget tersisa dan status
$budgetTersisa = $budget - $total_biaya;
$budgetStatus = ($total_biaya <= $budget) ? 'success' : 'danger';
$budgetText = ($total_biaya <= $budget) ? 'OK - Sesuai Budget!' : 'Over Budget! Pilih subset rekomendasi.';
$progressWidth = min(100, ($total_biaya / $budget) * 100);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi Modifikasi Vario 160</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header Section -->
    <div class="header-section">
        <div class="container">
            <h1><i class="bi bi-check-circle-fill me-3 text-success"></i>Hasil Rekomendasi Upgrade</h1>
            <p class="lead">
                Berdasarkan input Anda: 
                Tujuan "<strong><?php echo htmlspecialchars(ucfirst($tujuan)); ?></strong>" (<?php echo getTujuanDesc($tujuan); ?>), 
                Budget <strong>Rp <?php echo number_format($budget); ?></strong>, 
                Bagian "<strong><?php echo htmlspecialchars($bagian_text); ?></strong>", 
                Kondisi "<strong><?php echo htmlspecialchars(ucfirst($kondisi)); ?></strong>", 
                Mileage <strong><?php echo number_format($mileage); ?> km</strong>.
            </p>
        </div>
    </div>

    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Hasil Rekomendasi</li>
            </ol>
        </nav>

        <!-- ✅ TAMPILKAN BAGIAN YANG DIPILIH -->
        <?php if (!empty($bagian_array)): ?>
        <div class="alert alert-info">
            <i class="bi bi-funnel me-2"></i>
            <strong>Filter Aktif:</strong> Menampilkan upgrade untuk bagian: 
            <?php foreach ($bagian_array as $idx => $bg): ?>
                <span class="badge bg-primary"><?php echo htmlspecialchars(ucfirst($bg)); ?></span>
                <?php if ($idx < count($bagian_array) - 1) echo ', '; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Daftar Rekomendasi -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bi bi-list-ul me-2"></i>
                        <h5 class="mb-0">Rekomendasi Upgrade (<?php echo count($rekomendasi); ?> Item)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($rekomendasi) && $rekomendasi[0]['nama'] !== 'Budget Tidak Mencukupi'): ?>
                            <?php foreach ($rekomendasi as $index => $upgrade): ?>
                                <div class="rekomendasi-item fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 text-center">
                                            <i class="bi bi-gear-wide-connected display-4 text-primary mb-2" style="opacity: 0.7;"></i>
                                        </div>
                                        <div class="col-md-10">
                                            <h6 class="mb-2">
                                                <strong><?php echo htmlspecialchars($upgrade['nama']); ?></strong>
                                                <span class="badge bg-info"><?php echo htmlspecialchars($bagian_text); ?></span>
                                                <span class="badge bg-success">Rp <?php echo number_format($upgrade['biaya']); ?></span>
                                                <?php if ($upgrade['tenaga_ps'] > 0): ?>
                                                    <span class="badge bg-warning">+<?php echo $upgrade['tenaga_ps']; ?> PS</span>
                                                <?php endif; ?>
                                            </h6>
                                            <p class="text-muted mb-2"><?php echo htmlspecialchars($upgrade['deskripsi']); ?></p>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <strong>Pro:</strong>
                                                    <ul class="list-unstyled small pro-kontra">
                                                        <?php 
                                                        $proList = explode(',', $upgrade['pro']);
                                                        foreach ($proList as $pro): 
                                                            if (!empty(trim($pro))): 
                                                        ?>
                                                            <li><i class="bi bi-check-circle text-success me-1"></i><?php echo htmlspecialchars(trim($pro)); ?></li>
                                                        <?php 
                                                            endif;
                                                        endforeach; 
                                                        ?>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Kontra:</strong>
                                                    <ul class="list-unstyled small pro-kontra">
                                                        <?php 
                                                        $kontraList = explode(',', $upgrade['kontra']);
                                                        foreach ($kontraList as $kontra): 
                                                            if (!empty(trim($kontra))): 
                                                        ?>
                                                            <li><i class="bi bi-x-circle text-danger me-1"></i><?php echo htmlspecialchars(trim($kontra)); ?></li>
                                                        <?php 
                                                            endif;
                                                        endforeach; 
                                                        ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong><?php echo htmlspecialchars($rekomendasi[0]['nama']); ?></strong>
                                <p class="mb-0 mt-2"><?php echo htmlspecialchars($rekomendasi[0]['deskripsi']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Penjelasan Sistem -->
                <?php if (!empty($penjelasan)): ?>
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <i class="bi bi-lightbulb me-2"></i>
                        <strong>Penjelasan Sistem</strong>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <?php foreach ($penjelasan as $p): ?>
                                <li><?php echo htmlspecialchars($p); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Summary & Budget -->
            <div class="col-lg-4">
                <!-- Budget Summary -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-wallet2 me-2"></i>
                        <strong>Ringkasan Budget</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Budget Awal:</span>
                                <strong>Rp <?php echo number_format($budget); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Biaya:</span>
                                <strong class="text-danger">Rp <?php echo number_format($total_biaya); ?></strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span><strong>Budget Tersisa:</strong></span>
                                <strong class="text-<?php echo $budgetStatus; ?>">
                                    Rp <?php echo number_format($budgetTersisa); ?>
                                </strong>
                            </div>
                        </div>
                        
                        <div class="progress mb-2" style="height: 25px;">
                            <div class="progress-bar bg-<?php echo $budgetStatus; ?>" 
                                 role="progressbar" 
                                 style="width: <?php echo $progressWidth; ?>%;" 
                                 aria-valuenow="<?php echo $progressWidth; ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <?php echo round($progressWidth); ?>%
                            </div>
                        </div>
                        
                        <div class="alert alert-<?php echo $budgetStatus; ?> mb-0">
                            <i class="bi bi-<?php echo $budgetStatus == 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                            <?php echo $budgetText; ?>
                        </div>
                    </div>
                </div>

                <!-- Performance Summary -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <strong>Estimasi Performa</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><i class="bi bi-lightning-charge text-warning me-2"></i>Tenaga:</span>
                                <strong class="text-warning">+<?php echo $total_tenaga; ?> PS</strong>
                            </div>
                            <div class="progress mb-3" style="height: 10px;">
                                <div class="progress-bar bg-warning" 
                                     role="progressbar" 
                                     style="width: <?php echo min(100, $total_tenaga * 10); ?>%;">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><i class="bi bi-fuel-pump text-info me-2"></i>Efisiensi BBM:</span>
                                <strong class="text-<?php echo $total_bbm >= 0 ? 'success' : 'danger'; ?>">
                                    <?php echo $total_bbm >= 0 ? '+' : ''; ?><?php echo $total_bbm; ?>%
                                </strong>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-<?php echo $total_bbm >= 0 ? 'success' : 'danger'; ?>" 
                                     role="progressbar" 
                                     style="width: <?php echo min(100, abs($total_bbm) * 10); ?>%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ✅ BAGIAN YANG DIPILIH -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <i class="bi bi-funnel me-2"></i>
                        <strong>Bagian yang Di-Upgrade</strong>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($bagian_array)): ?>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($bagian_array as $bg): ?>
                                    <span class="badge bg-primary" style="font-size: 0.9rem; padding: 0.5rem 0.75rem;">
                                        <i class="bi bi-check-circle me-1"></i>
                                        <?php echo htmlspecialchars(ucfirst($bg)); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <span class="badge bg-secondary" style="font-size: 0.9rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-asterisk me-1"></i>Semua Bagian
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <i class="bi bi-tools me-2"></i>
                        <strong>Aksi</strong>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-primary">
                                <i class="bi bi-arrow-left me-2"></i>Cari Rekomendasi Lain
                            </a>
                            <button class="btn btn-success" onclick="window.print()">
                                <i class="bi bi-printer me-2"></i>Cetak Hasil
                            </button>
                            <button class="btn btn-info" onclick="shareResults()">
                                <i class="bi bi-share me-2"></i>Bagikan Hasil
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Share Results Function
        function shareResults() {
            const text = `Rekomendasi Upgrade Vario 160:\n` +
                         `Tujuan: <?php echo htmlspecialchars($tujuan); ?>\n` +
                         `Bagian: <?php echo htmlspecialchars($bagian_text); ?>\n` +
                         `Budget: Rp <?php echo number_format($budget); ?>\n` +
                         `Total Biaya: Rp <?php echo number_format($total_biaya); ?>\n` +
                         `Tenaga: +<?php echo $total_tenaga; ?> PS\n` +
                         `BBM: <?php echo $total_bbm >= 0 ? '+' : ''; ?><?php echo $total_bbm; ?>%`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Rekomendasi Upgrade Vario 160',
                    text: text
                }).catch(err => console.log('Error sharing:', err));
            } else {
                // Fallback: Copy to clipboard
                navigator.clipboard.writeText(text).then(() => {
                    alert('Hasil disalin ke clipboard!');
                });
            }
        }

        // Fade-in animation
        window.addEventListener('load', () => {
            document.body.classList.add('fade-in');
        });
    </script>
</body>
</html>
