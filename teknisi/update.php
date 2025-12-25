<?php

//include koneksi database
include('koneksi.php');

//get data dari form
$id_alat     = $_POST['id_alat'];
$nama_alat= $_POST['nama_alat'];
$tersedia = $_POST['tersedia'];
$keterangan=$_POST['keterangan'];
$gambar      = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));

//query update data ke dalam database berdasarkan ID
$query = "UPDATE teknisi1 SET nama_alat  = '$nama_alat' tersedia = '$tersedia' keterangan= '$keterangan' WHERE id_alat   = '$id_alat'";

//kondisi pengecekan apakah data berhasil diupdate atau tidak
if($connection->query($query)) {
    //redirect ke halaman index.php 
    header("location: index.php");
} else {
    //pesan error gagal update data
    echo "Data Gagal Diupate!";
}

?>