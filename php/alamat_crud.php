<?php
include "koneksi.php";

$action = $_GET['action'] ?? '';

if ($action == 'create') {
    // ===== CREATE (Tambah Alamat) =====
    $provinsi_id  = $_POST['provinsi_id'];
    $kabupaten_id = $_POST['kabupaten_id'];
    $kecamatan_id = $_POST['kecamatan_id'];
    $kelurahan_id = $_POST['kelurahan_id'];
    $jalan        = $_POST['jalan'];
    $tanggal      = date('Y-m-d H:i:s'); // otomatis ambil waktu saat ini

    $sql = "INSERT INTO alamat (provinsi_id, kabupaten_id, kecamatan_id, kelurahan_id, jalan, tanggal)
            VALUES ('$provinsi_id', '$kabupaten_id', '$kecamatan_id', '$kelurahan_id', '$jalan', '$tanggal')";
    $conn->query($sql);

    echo json_encode(["status" => "success", "message" => "Alamat berhasil disimpan."]);
}

// ===== READ (Tampilkan Data) =====
elseif ($action == 'read') {
    $query = "
        SELECT a.*, 
               p.nama AS provinsi, 
               k.nama AS kabupaten, 
               kc.nama AS kecamatan, 
               kl.nama AS kelurahan
        FROM alamat a
        LEFT JOIN provinsi p ON a.provinsi_id = p.id
        LEFT JOIN kabupaten k ON a.kabupaten_id = k.id
        LEFT JOIN kecamatan kc ON a.kecamatan_id = kc.id
        LEFT JOIN kelurahan kl ON a.kelurahan_id = kl.id
        ORDER BY a.id ASC
    ";
    $result = $conn->query($query);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
}

// ===== UPDATE (Edit Alamat) =====
elseif ($action == 'update') {
    $id           = $_POST['id'];
    $provinsi_id  = $_POST['provinsi_id'];
    $kabupaten_id = $_POST['kabupaten_id'];
    $kecamatan_id = $_POST['kecamatan_id'];
    $kelurahan_id = $_POST['kelurahan_id'];
    $jalan        = $_POST['jalan'];
    $tanggal      = date('Y-m-d H:i:s'); // update juga waktu edit

    $sql = "UPDATE alamat 
            SET provinsi_id='$provinsi_id', 
                kabupaten_id='$kabupaten_id', 
                kecamatan_id='$kecamatan_id', 
                kelurahan_id='$kelurahan_id', 
                jalan='$jalan',
                tanggal='$tanggal'
            WHERE id='$id'";
    $conn->query($sql);

    echo json_encode(["status" => "success", "message" => "Alamat berhasil diperbarui."]);
}

// ===== DELETE (Hapus Alamat) =====
elseif ($action == 'delete') {
    $id = $_POST['id'];
    $conn->query("DELETE FROM alamat WHERE id='$id'");

    // Setelah delete, urutkan ulang ID biar rapih
    $conn->query("SET @num := 0");
    $conn->query("UPDATE alamat SET id = @num := (@num + 1)");
    $conn->query("ALTER TABLE alamat AUTO_INCREMENT = 1");

    echo json_encode(["status" => "success", "message" => "Alamat berhasil dihapus dan ID diurutkan ulang."]);
}

?>
