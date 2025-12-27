<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KBS Rekomendasi Modifikasi Vario 160</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
        }
        .checkbox-item {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .checkbox-item:hover {
            background: #e9ecef;
            border-color: #1976d2;
        }
        .checkbox-item input[type="checkbox"]:checked + label {
            color: #1976d2;
            font-weight: 600;
        }
        .checkbox-item input[type="checkbox"] {
            cursor: pointer;
            width: 18px;
            height: 18px;
            margin-right: 0.5rem;
        }
        .select-all-btn {
            font-size: 0.875rem;
            padding: 0.25rem 0.75rem;
        }
    </style>
</head>
<body>
    <div class="header-section">
        <div class="container">
            <h1><i class="bi bi-speedometer2 me-3"></i>Sistem Rekomendasi Modifikasi Vario 160</h1>
            <p class="lead">Dapatkan saran upgrade berdasarkan kebutuhan, budget, dan kondisi motor Anda. Mudah, cepat, dan akurat!</p>
        </div>
    </div>

    <div class="container">
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-shield-lock me-2"></i>
            <strong>Admin:</strong> Kelola database sistem 
            <a href="admin.php" class="alert-link">di sini</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <div class="row g-4">
            <!-- Form Rekomendasi -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bi bi-gear-fill me-2"></i>
                        <h5 class="mb-0">Input Rekomendasi Modifikasi</h5>
                    </div>
                    <div class="card-body">
                        <form id="formRekomendasi" method="POST" action="process.php" novalidate>
                            <div class="row g-3">
                                <!-- Tujuan Modifikasi -->
                                <div class="col-md-6">
                                    <label class="form-label" for="tujuan">
                                        Tujuan Modifikasi 
                                        <i class="bi bi-info-circle text-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Pilih sesuai kebutuhan utama Anda"></i>
                                    </label>
                                    <select class="form-select" id="tujuan" name="tujuan" required>
                                        <option value="">Pilih Tujuan</option>
                                        <option value="tenaga">Peningkatan Tenaga & Performa</option>
                                        <option value="hemat">Hemat BBM & Efisiensi</option>
                                        <option value="suara">Suara Sporty & Estetika</option>
                                        <option value="harian">Penggunaan Harian & Nyaman</option>
                                        <option value="maintenance">Maintenance & Perbaikan</option>
                                        <option value="touring">Touring & Jarak Jauh</option>
                                    </select>
                                </div>

                                <!-- Budget -->
                                <div class="col-md-6">
                                    <label class="form-label" for="budget">
                                        Budget (Rp) 
                                        <i class="bi bi-currency-rupee text-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Kosongkan untuk tanpa batas"></i>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" id="budget" name="budget" min="0" placeholder="0 - Tak Terbatas">
                                    </div>
                                    <small class="text-muted">Biarkan kosong untuk rekomendasi tanpa batas biaya.</small>
                                </div>

                                <!-- Bagian yang Ingin Di-Upgrade (CHECKBOX) -->
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">
                                            Bagian yang Ingin Di-Upgrade 
                                            <i class="bi bi-car-front text-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Pilih satu atau lebih bagian (bisa multiple)"></i>
                                        </label>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-outline-primary select-all-btn" onclick="selectAllBagian()">
                                                <i class="bi bi-check-all me-1"></i>Pilih Semua
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary select-all-btn" onclick="clearAllBagian()">
                                                <i class="bi bi-x-circle me-1"></i>Hapus Semua
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="checkbox-group">
                                        <div class="checkbox-item">
                                            <input type="checkbox" id="bagian_mesin" name="bagian[]" value="mesin">
                                            <label for="bagian_mesin" style="cursor: pointer; margin: 0;">
                                                <i class="bi bi-gear-wide-connected text-primary me-1"></i>Mesin
                                            </label>
                                        </div>
                                        
                                        <div class="checkbox-item">
                                            <input type="checkbox" id="bagian_cvt" name="bagian[]" value="cvt">
                                            <label for="bagian_cvt" style="cursor: pointer; margin: 0;">
                                                <i class="bi bi-arrow-repeat text-success me-1"></i>CVT/Transmisi
                                            </label>
                                        </div>
                                        
                                        <div class="checkbox-item">
                                            <input type="checkbox" id="bagian_knalpot" name="bagian[]" value="knalpot">
                                            <label for="bagian_knalpot" style="cursor: pointer; margin: 0;">
                                                <i class="bi bi-soundwave text-danger me-1"></i>Knalpot/Exhaust
                                            </label>
                                        </div>
                                        
                                        <div class="checkbox-item">
                                            <input type="checkbox" id="bagian_sasis" name="bagian[]" value="sasis">
                                            <label for="bagian_sasis" style="cursor: pointer; margin: 0;">
                                                <i class="bi bi-bicycle text-warning me-1"></i>Sasis/Frame
                                            </label>
                                        </div>
                                        
                                        <div class="checkbox-item">
                                            <input type="checkbox" id="bagian_kelistrikan" name="bagian[]" value="kelistrikan">
                                            <label for="bagian_kelistrikan" style="cursor: pointer; margin: 0;">
                                                <i class="bi bi-lightning-charge text-info me-1"></i>Kelistrikan
                                            </label>
                                        </div>
                                        
                                        <div class="checkbox-item">
                                            <input type="checkbox" id="bagian_filter" name="bagian[]" value="filter">
                                            <label for="bagian_filter" style="cursor: pointer; margin: 0;">
                                                <i class="bi bi-funnel text-secondary me-1"></i>Filter
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <small class="text-muted d-block mt-2">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Biarkan kosong untuk rekomendasi dari semua bagian motor. Pilih multiple untuk fokus upgrade tertentu.
                                    </small>
                                </div>

                                <!-- Kondisi Motor -->
                                <div class="col-md-6">
                                    <label class="form-label" for="kondisi">
                                        Kondisi Motor 
                                        <i class="bi bi-exclamation-triangle text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Pengaruh rekomendasi maintenance"></i>
                                    </label>
                                    <select class="form-select" id="kondisi" name="kondisi" required>
                                        <option value="">Pilih Kondisi</option>
                                        <option value="standar">Standar (Baru/Original)</option>
                                        <option value="sudah_modif">Sudah Modif Ringan</option>
                                        <option value="rusak">Ada Masalah/Rusak</option>
                                        <option value="overheat">Sering Overheat</option>
                                        <option value="high_mileage">Mileage Tinggi (>20.000 km)</option>
                                    </select>
                                </div>

                                <!-- Mileage -->
                                <div class="col-md-6">
                                    <label class="form-label" for="mileage">
                                        Mileage (km) 
                                        <i class="bi bi-speedometer text-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Jarak tempuh mempengaruhi saran perawatan"></i>
                                    </label>
                                    <input type="number" class="form-control" id="mileage" name="mileage" min="0" value="0" placeholder="Contoh: 25000">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-4" id="submitBtn">
                                <i class="bi bi-search me-2"></i>Dapatkan Rekomendasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tooltip initialization
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

        // Select All Bagian
        function selectAllBagian() {
            document.querySelectorAll('input[name="bagian[]"]').forEach(checkbox => {
                checkbox.checked = true;
            });
        }

        // Clear All Bagian
        function clearAllBagian() {
            document.querySelectorAll('input[name="bagian[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
        }

        // Auto-focus on first input
        document.getElementById('tujuan').focus();

        // Form validation
        document.getElementById('formRekomendasi').addEventListener('submit', function(e) {
            const tujuan = document.getElementById('tujuan').value;
            const kondisi = document.getElementById('kondisi').value;
            
            if (!tujuan || !kondisi) {
                e.preventDefault();
                alert('Mohon lengkapi Tujuan dan Kondisi Motor!');
                return false;
            }
            
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        });
    </script>
</body>
</html>
