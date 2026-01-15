<?php
include "koneksi.php";
$type = $_GET['type'];

if($type == 'provinsi'){
  $q = $conn->query("SELECT * FROM provinsi ORDER BY nama ASC");
  echo "<option value=''>-- Pilih Provinsi --</option>";
  while($d = $q->fetch_assoc()){
    echo "<option value='{$d['id']}'>{$d['nama']}</option>";
  }
}

if($type == 'kabupaten'){
  $provinsi_id = $_GET['provinsi_id'];
  $q = $conn->query("SELECT * FROM kabupaten WHERE provinsi_id='$provinsi_id' ORDER BY nama ASC");
  echo "<option value=''>-- Pilih Kabupaten/Kota --</option>";
  while($d = $q->fetch_assoc()){
    echo "<option value='{$d['id']}'>{$d['nama']}</option>";
  }
}

if($type == 'kecamatan'){
  $kabupaten_id = $_GET['kabupaten_id'];
  $q = $conn->query("SELECT * FROM kecamatan WHERE kabupaten_id='$kabupaten_id' ORDER BY nama ASC");
  echo "<option value=''>-- Pilih Kecamatan --</option>";
  while($d = $q->fetch_assoc()){
    echo "<option value='{$d['id']}'>{$d['nama']}</option>";
  }
}

if($type == 'kelurahan'){
  $kecamatan_id = $_GET['kecamatan_id'];
  $q = $conn->query("SELECT * FROM kelurahan WHERE kecamatan_id='$kecamatan_id' ORDER BY nama ASC");
  echo "<option value=''>-- Pilih Kelurahan/Desa --</option>";
  while($d = $q->fetch_assoc()){
    echo "<option value='{$d['id']}'>{$d['nama']}</option>";
  }
}
?>
