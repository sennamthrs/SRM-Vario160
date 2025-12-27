<?php
session_start();
include 'config.php';

function humanKategori($text) {
    $text = str_replace('_', ' ', $text);
    return ucwords($text);
}

// Simple authentication
$admin_password = "admin123";
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
        if ($_POST['password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = "Password salah!";
        }
    }
    
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin Login - KBS Vario 160</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body>
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">🔐 Admin Login</h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Password Admin</label>
                                        <input type="password" class="form-control" name="password" required autofocus>
                                    </div>
                                    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - KBS Vario 160</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .admin-sidebar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            color: white;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .admin-content {
            padding: 2rem;
            background: #f8f9fa;
            min-height: 100vh;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .table-actions button {
            margin-right: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 admin-sidebar p-0">
                <div class="p-4">
                    <h4 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</h4>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#" onclick="showSection('dashboard'); return false;">
                            <i class="bi bi-house-door me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="#" onclick="showSection('upgrades'); return false;">
                            <i class="bi bi-gear-wide-connected me-2"></i>Kelola Upgrades
                        </a>
                        <a class="nav-link" href="#" onclick="showSection('aturan'); return false;">
                            <i class="bi bi-diagram-3 me-2"></i>Kelola Aturan
                        </a>
                        <hr class="bg-white">
                        <a class="nav-link" href="index.php" target="_blank">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Lihat Website
                        </a>
                        <a class="nav-link text-danger" href="?logout=1">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 admin-content">
                <!-- Dashboard Section -->
                <div id="dashboard-section" class="content-section">
                    <h2 class="mb-4">📊 Dashboard Overview</h2>
                    <div class="row g-4 mb-4">
                        <?php
                        $total_upgrades = $conn->query("SELECT COUNT(*) as total FROM upgrades")->fetch_assoc()['total'];
                        $total_aturan = $conn->query("SELECT COUNT(*) as total FROM aturan")->fetch_assoc()['total'];
                        $avg_biaya = $conn->query("SELECT AVG(biaya) as avg FROM upgrades")->fetch_assoc()['avg'];
                        ?>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted">Total Upgrades</h6>
                                        <h2 class="mb-0"><?php echo $total_upgrades; ?></h2>
                                    </div>
                                    <i class="bi bi-gear-fill display-4 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted">Total Aturan</h6>
                                        <h2 class="mb-0"><?php echo $total_aturan; ?></h2>
                                    </div>
                                    <i class="bi bi-diagram-3-fill display-4 text-success"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted">Rata-rata Biaya</h6>
                                        <h2 class="mb-0">Rp <?php echo number_format($avg_biaya); ?></h2>
                                    </div>
                                    <i class="bi bi-currency-dollar display-4 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h5>Selamat Datang, Admin! 👋</h5>
                            <p class="text-muted">Gunakan menu di samping untuk mengelola database sistem rekomendasi.</p>
                        </div>
                    </div>
                </div>

                <!-- Upgrades Section -->
                <div id="upgrades-section" class="content-section" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>🔧 Kelola Data Upgrades</h2>
                        <button class="btn btn-primary" onclick="showUpgradeModal(); return false;">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Upgrade
                        </button>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="upgradesTable" class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama</th>
                                            <th>Biaya</th>
                                            <th>Tenaga (PS)</th>
                                            <th>BBM (%)</th>
                                            <th>Kategori</th>
                                            <th>Prioritas</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = $conn->query("SELECT * FROM upgrades ORDER BY id DESC");
                                        while ($row = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                                            <td>Rp <?php echo number_format($row['biaya']); ?></td>
                                            <td><span class="badge bg-warning">+<?php echo $row['tenaga_ps']; ?> PS</span></td>
                                            <td><span class="badge bg-success"><?php echo $row['bbm_persen']; ?>%</span></td>
                                            <td><span class="badge bg-info"><?php echo htmlspecialchars($row['kategori'] ?? '-'); ?></span></td>
                                            <td><?php echo htmlspecialchars($row['prioritas'] ?? '-'); ?></td>
                                            <td class="table-actions">
                                                <button class="btn btn-sm btn-info" onclick='editUpgrade(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>); return false;'>
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="deleteUpgrade(<?php echo $row['id']; ?>); return false;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aturan Section -->
                <div id="aturan-section" class="content-section" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>📋 Kelola Aturan Inferensi</h2>
                        <button class="btn btn-success" onclick="showAturanModal(); return false;">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Aturan
                        </button>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="aturanTable" class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Kondisi (IF)</th>
                                            <th>Aksi (THEN)</th>
                                            <th>Prioritas</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = $conn->query("SELECT * FROM aturan ORDER BY prioritas_level DESC, id DESC");
                                        while ($row = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><code><?php echo htmlspecialchars($row['kondisi']); ?></code></td>
                                            <td><code><?php echo htmlspecialchars($row['aksi']); ?></code></td>
                                            <td><span class="badge bg-primary"><?php echo $row['prioritas_level']; ?></span></td>
                                            <td class="table-actions">
                                                <button class="btn btn-sm btn-info" onclick='editAturan(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>); return false;'>
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="deleteAturan(<?php echo $row['id']; ?>); return false;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upgrade -->
    <div class="modal fade" id="upgradeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="upgradeModalTitle">Tambah Upgrade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="upgradeForm">
                    <div class="modal-body">
                        <input type="hidden" name="type" value="upgrade">
                        <input type="hidden" id="upgrade_id" name="id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Upgrade *</label>
                                <input type="text" class="form-control" id="upgrade_nama" name="nama" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Biaya (Rp) *</label>
                                <input type="number" class="form-control" id="upgrade_biaya" name="biaya" required min="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi *</label>
                                <textarea class="form-control" id="upgrade_deskripsi" name="deskripsi" rows="3" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tenaga (PS)</label>
                                <input type="number" class="form-control" id="upgrade_tenaga" name="tenaga_ps" value="0" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">BBM (%)</label>
                                <input type="number" class="form-control" id="upgrade_bbm" name="bbm_persen" value="0">
                                <small class="text-muted">Positif = hemat, Negatif = boros</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Prioritas</label>
                                <select class="form-select" id="upgrade_prioritas" name="prioritas">
                                    <option value="">Pilih Prioritas</option>
                                    <option value="tinggi">Tinggi</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="rendah">Rendah</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Syarat (opsional)</label>
                                <input type="text" class="form-control" id="upgrade_syarat" name="syarat" placeholder="Contoh: mileage>20000">
                                <small class="text-muted">Format: kondisi1 AND kondisi2</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori/Bagian</label>
                                <?php
                                    $kategoriDB = [];
                                    $res = $conn->query("SELECT DISTINCT kategori FROM upgrades WHERE kategori IS NOT NULL AND kategori <> '' ORDER BY kategori");
                                    while ($k = $res->fetch_assoc()) {
                                        $kategoriDB[] = $k['kategori'];
                                    }
                                    $kategoriDB = array_unique($kategoriDB);
                                    sort($kategoriDB);
                                ?>
                                <select class="form-select" id="upgrade_kategori" name="kategori">
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($kategoriDB as $kat): ?>
                                        <option value="<?php echo htmlspecialchars($kat); ?>">
                                            <?php echo humanKategori($kat); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pro (Kelebihan)</label>
                                <textarea class="form-control" id="upgrade_pro" name="pro" rows="2" placeholder="Pisahkan dengan koma (,)"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kontra (Kekurangan)</label>
                                <textarea class="form-control" id="upgrade_kontra" name="kontra" rows="2" placeholder="Pisahkan dengan koma (,)"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Aturan -->
    <div class="modal fade" id="aturanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aturanModalTitle">Tambah Aturan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="aturanForm">
                    <div class="modal-body">
                        <input type="hidden" id="aturan_id" name="id">
                        <input type="hidden" id="aturan_aksi" name="aksi">

                        <!-- Kondisi Builder -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <strong>IF (Kondisi)</strong> - Kapan aturan ini berlaku?
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Tujuan</label>
                                        <select class="form-select" id="kondisi_tujuan">
                                            <option value="">Semua Tujuan</option>
                                            <option value="tenaga">Tenaga</option>
                                            <option value="hemat">Hemat/Eco</option>
                                            <option value="suara">Suara</option>
                                            <option value="harian">Harian</option>
                                            <option value="maintenance">Maintenance</option>
                                            <option value="touring">Touring</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Kondisi Motor</label>
                                        <select class="form-select" id="kondisi_kondisi">
                                            <option value="">Semua Kondisi</option>
                                            <option value="standar">Standar</option>
                                            <option value="sudah_modif">Sudah Modif</option>
                                            <option value="rusak">Rusak</option>
                                            <option value="overheat">Overheat</option>
                                            <option value="high_mileage">High Mileage</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Bagian Motor</label>
                                        <select class="form-select" id="kondisi_bagian">
                                            <option value="">Semua Bagian</option>
                                            <option value="mesin">Mesin</option>
                                            <option value="cvt">CVT</option>
                                            <option value="knalpot">Knalpot</option>
                                            <option value="sasis">Sasis</option>
                                            <option value="kelistrikan">Kelistrikan</option>
                                            <option value="filter">Filter</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Budget Minimum</label>
                                        <div class="input-group">
                                            <select class="form-select" id="kondisi_budget_op" style="max-width: 80px;">
                                                <option value="">-</option>
                                                <option value=">=">≥</option>
                                                <option value="<"><</option>
                                            </select>
                                            <input type="number" class="form-control" id="kondisi_budget" placeholder="Contoh: 500000">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Mileage</label>
                                        <div class="input-group">
                                            <select class="form-select" id="kondisi_mileage_op" style="max-width: 80px;">
                                                <option value="">-</option>
                                                <option value=">=">≥</option>
                                                <option value="<"><</option>
                                            </select>
                                            <input type="number" class="form-control" id="kondisi_mileage" placeholder="Contoh: 20000">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Kondisi Manual (Advanced)</label>
                                        <input type="text" class="form-control" id="aturan_kondisi" name="kondisi" placeholder="Contoh: tujuan=tenaga AND budget>=1000000" required>
                                        <small class="text-muted">Kosongkan untuk auto-generate dari form di atas</small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="generateKondisi(); return false;">
                                    <i class="bi bi-arrow-repeat me-1"></i>Generate Kondisi
                                </button>
                            </div>
                        </div>

                        <!-- Aksi Builder -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <strong>THEN (Aksi)</strong> - Apa yang direkomendasikan?
                            </div>
                            <div class="card-body">
                                <label class="form-label">Kategori Upgrade yang Direkomendasikan *</label>
                                <select class="form-select" id="aturan_kategori_upgrade" name="kategori_upgrade[]" multiple size="8" required>
                                    <?php
                                        $resKat = $conn->query("SELECT DISTINCT kategori FROM upgrades WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori ASC");
                                        while ($k = $resKat->fetch_assoc()):
                                            $kat = htmlspecialchars($k['kategori']);
                                    ?>
                                        <option value="<?= $kat ?>"><?= humanKategori($kat) ?></option>
                                    <?php endwhile; ?>
                                </select>
                                <small class="text-muted">*Tahan CTRL (Windows) atau CMD (Mac) untuk memilih lebih dari satu</small>
                            </div>
                        </div>

                        <!-- Penjelasan & Prioritas -->
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Penjelasan (untuk user)</label>
                                <textarea class="form-control" id="aturan_penjelasan" name="penjelasan" rows="2" placeholder="Contoh: Untuk peningkatan tenaga dengan budget tinggi, disarankan upgrade mesin"></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Prioritas Level *</label>
                                <input type="number" class="form-control" id="aturan_prioritas" name="prioritas_level" value="5" min="1" max="10" required>
                                <small class="text-muted">1-10 (10 = tertinggi)</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Kategori Aturan (opsional)</label>
                                <input type="text" class="form-control" id="aturan_kategori" name="kategori" placeholder="Contoh: TENAGA_BUDGET_TINGGI">
                                <small class="text-muted">Untuk pengelompokan aturan</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Aturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        console.log('Admin script loaded');

        // Initialize DataTables
        $(document).ready(function() {
            console.log('Document ready');
            
            $('#upgradesTable').DataTable({
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                pageLength: 10,
                order: [[0, 'desc']]
            });
            
            $('#aturanTable').DataTable({
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                pageLength: 10,
                order: [[3, 'desc']]
            });
        });

        // Section Navigation
        function showSection(section) {
            console.log('Showing section:', section);
            document.querySelectorAll('.content-section').forEach(el => el.style.display = 'none');
            document.getElementById(section + '-section').style.display = 'block';
            
            document.querySelectorAll('.admin-sidebar .nav-link').forEach(el => el.classList.remove('active'));
            event.target.classList.add('active');
        }

        // ==========================================
        // UPGRADE CRUD FUNCTIONS
        // ==========================================
        
        function showUpgradeModal(data = null) {
            console.log('showUpgradeModal called', data);
            document.getElementById('upgradeForm').reset();
            document.getElementById('upgradeModalTitle').textContent = data ? 'Edit Upgrade' : 'Tambah Upgrade';
            
            if (data) {
                document.getElementById('upgrade_id').value = data.id;
                document.getElementById('upgrade_nama').value = data.nama;
                document.getElementById('upgrade_biaya').value = data.biaya;
                document.getElementById('upgrade_deskripsi').value = data.deskripsi;
                document.getElementById('upgrade_tenaga').value = data.tenaga_ps || 0;
                document.getElementById('upgrade_bbm').value = data.bbm_persen || 0;
                document.getElementById('upgrade_prioritas').value = data.prioritas || '';
                document.getElementById('upgrade_syarat').value = data.syarat || '';
                document.getElementById('upgrade_kategori').value = data.kategori || '';
                document.getElementById('upgrade_pro').value = data.pro || '';
                document.getElementById('upgrade_kontra').value = data.kontra || '';
            }
            
            var myModal = new bootstrap.Modal(document.getElementById('upgradeModal'));
            myModal.show();
        }

        function editUpgrade(data) {
            console.log('editUpgrade called', data);
            showUpgradeModal(data);
        }

        document.getElementById('upgradeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Upgrade form submitted');
            
            const formData = new FormData(this);
            const id = document.getElementById('upgrade_id').value;
            formData.append('action', id ? 'update' : 'create');
            formData.append('type', 'upgrade');
            
            fetch('admin_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Response:', data);
                if (data.success) {
                    alert(data.message);
                    var modalEl = document.getElementById('upgradeModal');
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    localStorage.setItem("admin_last_section", "upgrades");
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error);
            });
        });

        function deleteUpgrade(id) {
            if (confirm('Yakin ingin menghapus upgrade ini?')) {
                fetch('admin_handler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=delete&type=upgrade&id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        localStorage.setItem("admin_last_section", "upgrades");
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error);
                });
            }
        }

        // ==========================================
        // ATURAN CRUD FUNCTIONS
        // ==========================================
        
        function showAturanModal(data = null) {
            console.log('showAturanModal called', data);
            
            // Reset form
            document.getElementById('aturanForm').reset();
            document.getElementById('aturanModalTitle').textContent = data ? 'Edit Aturan' : 'Tambah Aturan';

            // Reset kondisi builder
            document.getElementById('kondisi_tujuan').value = '';
            document.getElementById('kondisi_kondisi').value = '';
            document.getElementById('kondisi_bagian').value = '';
            document.getElementById('kondisi_budget_op').value = '';
            document.getElementById('kondisi_budget').value = '';
            document.getElementById('kondisi_mileage_op').value = '';
            document.getElementById('kondisi_mileage').value = '';

            // Reset pilihan kategori
            const select = document.getElementById('aturan_kategori_upgrade');
            if (select) {
                Array.from(select.options).forEach(o => o.selected = false);
            }
            
            if (data) {
                document.getElementById('aturan_id').value = data.id;
                document.getElementById('aturan_kondisi').value = data.kondisi;
                document.getElementById('aturan_penjelasan').value = data.penjelasan || '';
                document.getElementById('aturan_prioritas').value = data.prioritas_level;
                document.getElementById('aturan_kategori').value = data.kategori || '';

                // Parse kondisi untuk mengisi form builder
                parseKondisiToForm(data.kondisi);

                // Parse aksi untuk select kategori
                if (data.aksi && select) {
                    let raw = data.aksi.replace(/^kategori:\s*/i, '').trim();
                    let list = raw.split(',').map(v => v.trim());

                    for (let opt of select.options) {
                        if (list.includes(opt.value)) {
                            opt.selected = true;
                        }
                    }
                }
            }

            console.log('Opening modal...');
            var myModal = new bootstrap.Modal(document.getElementById('aturanModal'));
            myModal.show();
            console.log('Modal shown');
        }

        function parseKondisiToForm(kondisiStr) {
            console.log('Parsing kondisi:', kondisiStr);
            const parts = kondisiStr.split(' AND ');
            
            parts.forEach(part => {
                part = part.trim();
                
                if (part.startsWith('tujuan=')) {
                    document.getElementById('kondisi_tujuan').value = part.split('=')[1];
                }
                else if (part.startsWith('kondisi=')) {
                    document.getElementById('kondisi_kondisi').value = part.split('=')[1];
                }
                else if (part.startsWith('bagian=')) {
                    document.getElementById('kondisi_bagian').value = part.split('=')[1];
                }
                else if (part.startsWith('budget')) {
                    if (part.includes('>=')) {
                        document.getElementById('kondisi_budget_op').value = '>=';
                        document.getElementById('kondisi_budget').value = part.split('>=')[1];
                    } else if (part.includes('<')) {
                        document.getElementById('kondisi_budget_op').value = '<';
                        document.getElementById('kondisi_budget').value = part.split('<')[1];
                    }
                }
                else if (part.startsWith('mileage')) {
                    if (part.includes('>=')) {
                        document.getElementById('kondisi_mileage_op').value = '>=';
                        document.getElementById('kondisi_mileage').value = part.split('>=')[1];
                    } else if (part.includes('<')) {
                        document.getElementById('kondisi_mileage_op').value = '<';
                        document.getElementById('kondisi_mileage').value = part.split('<')[1];
                    }
                }
            });
        }

        function editAturan(data) {
            console.log('editAturan called', data);
            showAturanModal(data);
        }

        function generateKondisi() {
            console.log('generateKondisi called');
            let conditions = [];
            
            const tujuan = document.getElementById('kondisi_tujuan').value;
            if (tujuan) conditions.push(`tujuan=${tujuan}`);
            
            const kondisi = document.getElementById('kondisi_kondisi').value;
            if (kondisi) conditions.push(`kondisi=${kondisi}`);
            
            const bagian = document.getElementById('kondisi_bagian').value;
            if (bagian) conditions.push(`bagian=${bagian}`);
            
            const budgetOp = document.getElementById('kondisi_budget_op').value;
            const budget = document.getElementById('kondisi_budget').value;
            if (budgetOp && budget) conditions.push(`budget${budgetOp}${budget}`);
            
            const mileageOp = document.getElementById('kondisi_mileage_op').value;
            const mileage = document.getElementById('kondisi_mileage').value;
            if (mileageOp && mileage) conditions.push(`mileage${mileageOp}${mileage}`);
            
            if (conditions.length > 0) {
                document.getElementById('aturan_kondisi').value = conditions.join(' AND ');
                alert('Kondisi berhasil di-generate! ✅');
            } else {
                alert('Pilih minimal satu kondisi!');
            }
        }

        document.getElementById('aturanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Aturan form submitted');

            let select = document.getElementById('aturan_kategori_upgrade');
            let chosen = [];

            for (let opt of select.options) {
                if (opt.selected) chosen.push(opt.value);
            }

            if (chosen.length === 0) {
                alert("Pilih minimal satu kategori upgrade.");
                return;
            }

            const kondisi = document.getElementById('aturan_kondisi').value.trim();
            if (!kondisi) {
                alert("Kondisi tidak boleh kosong! Gunakan tombol 'Generate Kondisi' atau isi manual.");
                return;
            }

            let aksiFinal = "kategori: " + chosen.join(', ');
            document.getElementById('aturan_aksi').value = aksiFinal;

            const formData = new FormData(this);
            const id = document.getElementById('aturan_id').value;
            formData.append('action', id ? 'update' : 'create');
            formData.append('type', 'aturan');

            console.log('Sending data to server...');

            fetch('admin_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Response:', data);
                if (data.success) {
                    alert(data.message);
                    var modalEl = document.getElementById('aturanModal');
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    localStorage.setItem("admin_last_section", "aturan");
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error);
            });
        });

        function deleteAturan(id) {
            if (confirm('Yakin ingin menghapus aturan ini?')) {
                fetch('admin_handler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=delete&type=aturan&id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        localStorage.setItem("admin_last_section", "aturan");
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error);
                });
            }
        }

        // Test modal on page load
        console.log('Testing modal elements...');
        console.log('Upgrade Modal:', document.getElementById('upgradeModal'));
        console.log('Aturan Modal:', document.getElementById('aturanModal'));
        console.log('Bootstrap version:', bootstrap.Modal ? 'Loaded' : 'Not loaded');

        // =========================================================
        // SIMPAN SECTION TERAKHIR DI LOCALSTORAGE
        // =========================================================

        document.addEventListener("DOMContentLoaded", function () {
            let last = localStorage.getItem("admin_last_section");
            if (last) {
                showSection(last);
            } else {
                showSection("dashboard");
            }
        });

        // Override showSection() agar menyimpan state
        function showSection(section) {
            console.log('Showing section:', section);
            document.querySelectorAll('.content-section').forEach(el => el.style.display = 'none');
            document.getElementById(section + '-section').style.display = 'block';
            
            document.querySelectorAll('.admin-sidebar .nav-link').forEach(el => el.classList.remove('active'));
            event.target.classList.add('active');

            // Save state
            localStorage.setItem("admin_last_section", section);
        }
    </script>
</body>
</html>
