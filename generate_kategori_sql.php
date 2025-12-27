<?php
/**
 * GENERATOR SQL Aksi → Kategori (Versi Final)
 * --------------------------------------------------------------
 * - Tidak mengubah database
 * - Hanya membaca tabel aturan & upgrades
 * - Menggenerate file SQL: hasil_konversi_aturan.sql
 *   berisi UPDATE aturan SET aksi='kategori: ...' WHERE id=X;
 */

include 'config.php';

/* ============================================================
   1. LOAD KATEGORI DARI UPGRADES
   ============================================================ */
$kategori_db = [];
$q = $conn->query("SELECT LOWER(nama) AS nama, LOWER(kategori) AS kategori FROM upgrades");
while ($r = $q->fetch_assoc()) {
    $kategori_db[$r['nama']] = $r['kategori'];
}

/* ============================================================
   2. MAPPING KEYWORD → KATEGORI BARU (snake_case)
   ============================================================ */

$map = [
    // Pendinginan
    'big radiator'    => 'radiator_big',
    'radiator big'    => 'radiator_big',
    'radiator'        => 'radiator',
    'coolant'         => 'coolant',
    'kipas radiator'  => 'kipas_radiator',
    'kipas'           => 'kipas_radiator',
    'selang radiator' => 'selang_radiator',
    'tutup radiator'  => 'radiator_cap',

    // Rem & pengereman
    'kampas rem'      => 'kampas_rem',
    'kampas'          => 'kampas_rem',
    'disc brake'      => 'disc',
    'cakram'          => 'disc',
    'master rem'      => 'master_rem',
    'selang rem'      => 'selang_rem',
    'minyak rem'      => 'minyak_rem',
    'rem'             => 'rem',

    // Mesin & oli
    'oli gardan'      => 'oli_gardan',
    'oli shock'       => 'oli_shock',
    'fork oil'        => 'oli_shock',
    'oli'             => 'oli_mesin',
    'bore up'         => 'bore_up',
    'camshaft'        => 'camshaft',
    'injector'        => 'injector',
    'coating'         => 'coating',
    'busi'            => 'busi',
    'koil'            => 'koil',

    // CVT
    'v-belt'          => 'cvt_belt',
    'vbelt'           => 'cvt_belt',
    'belt'            => 'cvt_belt',
    'roller'          => 'roller',
    'pulley'          => 'cvt_pulley',
    'kopling ganda'   => 'cvt_kopling',
    'kopling'         => 'cvt_kopling',

    // Knalpot
    'knalpot'         => 'knalpot_racing',
    'exhaust'         => 'knalpot_racing',

    // ECU & listrik
    'ecu juken'       => 'ecu_racing',
    'ecu'             => 'ecu_racing',
    'reflash'         => 'ecu_reflash_low',
    'aki'             => 'aki',
    'lampu'           => 'lampu',
    'led'             => 'lampu',
    'speedometer'     => 'speedometer',
    'alarm'           => 'alarm',

    // Body & sasis
    'shock belakang ohlins' => 'shockbreaker_premium',
    'ohlins'         => 'shockbreaker_premium',
    'shock belakang' => 'shockbreaker',
    'shock depan'    => 'shockbreaker',
    'shock'          => 'shockbreaker',
    'ban battlax'    => 'ban_premium',
    'battlax'        => 'ban_premium',
    'ban'            => 'ban',
    'velg'           => 'velg',
    'swing arm'      => 'swing_arm',
    'spion'          => 'spion',
    'jok'            => 'jok',
    'baut'           => 'baut',

    // Touring
    'turing'         => 'ban_touring',
    'touring'        => 'ban_touring',
];

/* ============================================================
   3. FUNGSI TEMUKAN KATEGORI DARI NAMA BARANG
   ============================================================ */
function cariKategori($nama, $kategori_db, $map)
{
    $nama_lc = strtolower($nama);

    // 1. Cek di tabel upgrades
    foreach ($kategori_db as $nm => $kat) {
        if (str_contains($nama_lc, $nm)) {
            return $kat;
        }
    }

    // 2. Cek keyword mapping
    foreach ($map as $kw => $kat) {
        if (str_contains($nama_lc, $kw)) {
            return $kat;
        }
    }

    // 3. Tidak ditemukan (versi B = skip)
    return null;
}

/* ============================================================
   4. PROSES SETIAP BARIS ATURAN
   ============================================================ */

$out_sql = "";
$q2 = $conn->query("SELECT id, aksi FROM aturan ORDER BY id ASC");

while ($row = $q2->fetch_assoc()) {
    $id   = $row['id'];
    $aksi = trim($row['aksi']);

    if ($aksi === '') continue;

    // Buang prefix 'rekomendasikan'
    $aksi_clean = preg_replace('/^rekomendasikan\\s*/i', '', $aksi);

    // Pecah berdasarkan koma
    $items = array_filter(array_map('trim', explode(',', $aksi_clean)));
    if (empty($items)) continue;

    $kategori_list = [];

    foreach ($items as $item) {
        $kat = cariKategori($item, $kategori_db, $map);
        if ($kat && !in_array($kat, $kategori_list)) {
            $kategori_list[] = $kat;
        }
    }

    if (empty($kategori_list)) {
        // Tidak ada kategori valid → skip
        continue;
    }

    // Format final
    $aksi_baru = 'kategori: ' . implode(', ', $kategori_list);
    $aksi_baru_escaped = $conn->real_escape_string($aksi_baru);

    // Tambahkan ke output SQL
    $out_sql .= "UPDATE aturan SET aksi = '$aksi_baru_escaped' WHERE id = $id;\n";
}

/* ============================================================
   5. SIMPAN KE FILE .sql
   ============================================================ */

file_put_contents("hasil_konversi_aturan.sql", $out_sql);

echo "DONE!\n";
echo "File berhasil dibuat: hasil_konversi_aturan.sql\n";
?>
