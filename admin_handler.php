<?php
session_start();
include 'config.php';

// Security check
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$type   = $_POST['type'] ?? 'upgrade';

try {
    if ($type === 'upgrade') {

        // =========================
        // CRUD UNTUK TABEL UPGRADES
        // =========================

        if ($action === 'create') {
            $nama        = $conn->real_escape_string($_POST['nama']);
            $biaya       = (int) $_POST['biaya'];
            $deskripsi   = $conn->real_escape_string($_POST['deskripsi']);
            $tenaga_ps   = (int) ($_POST['tenaga_ps'] ?? 0);
            $bbm_persen  = (int) ($_POST['bbm_persen'] ?? 0);
            $prioritas   = $conn->real_escape_string($_POST['prioritas'] ?? '');
            $syarat      = $conn->real_escape_string($_POST['syarat'] ?? '');
            $pro         = $conn->real_escape_string($_POST['pro'] ?? '');
            $kontra      = $conn->real_escape_string($_POST['kontra'] ?? '');
            $kategori    = $conn->real_escape_string($_POST['kategori'] ?? '');

            $sql = "INSERT INTO upgrades (
                        nama, biaya, deskripsi, tenaga_ps, bbm_persen,
                        prioritas, syarat, pro, kontra, kategori
                    ) VALUES (
                        '$nama', $biaya, '$deskripsi', $tenaga_ps, $bbm_persen,
                        '$prioritas', '$syarat', '$pro', '$kontra', '$kategori'
                    )";

            if ($conn->query($sql)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Upgrade berhasil ditambahkan!',
                    'id'      => $conn->insert_id
                ]);
            } else {
                throw new Exception($conn->error);
            }

        } elseif ($action === 'update') {
            $id          = (int) $_POST['id'];
            $nama        = $conn->real_escape_string($_POST['nama']);
            $biaya       = (int) $_POST['biaya'];
            $deskripsi   = $conn->real_escape_string($_POST['deskripsi']);
            $tenaga_ps   = (int) ($_POST['tenaga_ps'] ?? 0);
            $bbm_persen  = (int) ($_POST['bbm_persen'] ?? 0);
            $prioritas   = $conn->real_escape_string($_POST['prioritas'] ?? '');
            $syarat      = $conn->real_escape_string($_POST['syarat'] ?? '');
            $pro         = $conn->real_escape_string($_POST['pro'] ?? '');
            $kontra      = $conn->real_escape_string($_POST['kontra'] ?? '');
            $kategori    = $conn->real_escape_string($_POST['kategori'] ?? '');

            $sql = "UPDATE upgrades SET 
                        nama        = '$nama',
                        biaya       = $biaya,
                        deskripsi   = '$deskripsi',
                        tenaga_ps   = $tenaga_ps,
                        bbm_persen  = $bbm_persen,
                        prioritas   = '$prioritas',
                        syarat      = '$syarat',
                        pro         = '$pro',
                        kontra      = '$kontra',
                        kategori    = '$kategori'
                    WHERE id = $id";

            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Upgrade berhasil diupdate!']);
            } else {
                throw new Exception($conn->error);
            }

        } elseif ($action === 'delete') {
            $id  = (int) $_POST['id'];
            $sql = "DELETE FROM upgrades WHERE id=$id";

            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Upgrade berhasil dihapus!']);
            } else {
                throw new Exception($conn->error);
            }
        }

    } elseif ($type === 'aturan') {

        // =======================
        // CRUD UNTUK TABEL ATURAN
        // =======================

        if ($action === 'create') {
            $kondisi         = $conn->real_escape_string($_POST['kondisi']);
            $aksi            = $conn->real_escape_string($_POST['aksi']);
            $penjelasan      = $conn->real_escape_string($_POST['penjelasan'] ?? '');
            $prioritas_level = (int) ($_POST['prioritas_level'] ?? 1);

            $kategori = $conn->real_escape_string($_POST['kategori'] ?? '');

            $sql = "INSERT INTO aturan (kondisi, aksi, penjelasan, prioritas_level, kategori)
                    VALUES ('$kondisi', '$aksi', '$penjelasan', $prioritas_level, '$kategori')";

            if ($conn->query($sql)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Aturan berhasil ditambahkan!',
                    'id'      => $conn->insert_id
                ]);
            } else {
                throw new Exception($conn->error);
            }

        } elseif ($action === 'update') {
            $id              = (int) $_POST['id'];
            $kondisi         = $conn->real_escape_string($_POST['kondisi']);
            $aksi            = $conn->real_escape_string($_POST['aksi']);
            $penjelasan      = $conn->real_escape_string($_POST['penjelasan'] ?? '');
            $prioritas_level = (int) ($_POST['prioritas_level'] ?? 1);

            $kategori = $conn->real_escape_string($_POST['kategori'] ?? '');

            $sql = "UPDATE aturan SET
                        kondisi='$kondisi',
                        aksi='$aksi',
                        penjelasan='$penjelasan',
                        prioritas_level=$prioritas_level,
                        kategori='$kategori'
                    WHERE id=$id";

            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Aturan berhasil diupdate!']);
            } else {
                throw new Exception($conn->error);
            }

        } elseif ($action === 'delete') {
            $id  = (int) $_POST['id'];
            $sql = "DELETE FROM aturan WHERE id=$id";

            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Aturan berhasil dihapus!']);
            } else {
                throw new Exception($conn->error);
            }
        }
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
