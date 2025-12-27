  <?php
  include 'config.php';

  $action = $_GET['action'] ?? $_POST['action'] ?? '';

  if ($action == 'read') {
      $id = $_GET['id'] ?? null;
      if ($id) {
          $sql = "SELECT * FROM upgrades WHERE id = $id";
          $result = $conn->query($sql);
          echo json_encode($result->fetch_assoc());
      } else {
          $sql = "SELECT * FROM upgrades";
          $result = $conn->query($sql);
          echo '<ul class="list-group">';
          while ($row = $result->fetch_assoc()) {
              echo "<li class='list-group-item'>ID: {$row['id']} - {$row['nama']} (Rp " . number_format($row['biaya']) . ")</li>";
          }
          echo '</ul>';
      }
  } elseif ($action == 'create') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $biaya = (int)$_POST['biaya'];
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $tenaga_ps = (int)($_POST['tenaga_ps'] ?? 0);
    $bbm_persen = (int)($_POST['bbm_persen'] ?? 0);
    $pro = $conn->real_escape_string($_POST['pro'] ?? '');
    $kontra = $conn->real_escape_string($_POST['kontra'] ?? '');
    $sql = "INSERT INTO upgrades (nama, biaya, deskripsi, tenaga_ps, bbm_persen, pro, kontra) VALUES ('$nama', $biaya, '$deskripsi', $tenaga_ps, $bbm_persen, '$pro', '$kontra')";
    if ($conn->query($sql)) {
        echo "Data ditambahkan! (ID: " . $conn->insert_id . ")";
    } else {
        echo "Error: " . $conn->error;
    }
} elseif ($action == 'update') {
    $id = (int)$_POST['id'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $biaya = (int)$_POST['biaya'];
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $tenaga_ps = (int)($_POST['tenaga_ps'] ?? 0);
    $bbm_persen = (int)($_POST['bbm_persen'] ?? 0);
    $pro = $conn->real_escape_string($_POST['pro'] ?? '');
    $kontra = $conn->real_escape_string($_POST['kontra'] ?? '');
    $sql = "UPDATE upgrades SET nama='$nama', biaya=$biaya, deskripsi='$deskripsi', tenaga_ps=$tenaga_ps, bbm_persen=$bbm_persen, pro='$pro', kontra='$kontra' WHERE id=$id";
    if ($conn->query($sql)) {
        echo "Data diupdate!";
    } else {
        echo "Error: " . $conn->error;
    }
  } elseif ($action == 'delete') {
      $id = $_GET['id'] ?? $_POST['id'];
      $sql = "DELETE FROM upgrades WHERE id=$id";
      if ($conn->query($sql)) {
          echo "Data dihapus!";
      } else {
          echo "Error: " . $conn->error;
      }
  }
  ?>
  