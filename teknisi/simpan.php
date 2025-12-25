<?php

//include koneksi database
include('koneksi.php');

//get data dari form
$nama_alat           = $_POST['nama_alat'];
$tersedia            = $_POST['tersedia'];
$keterangan          = $_POST['keterangan'];

//query insert data ke dalam database
$query = "INSERT INTO teknisi1 (nama_alat, tersedia, keterangan) VALUES ('$nama_alat', '$tersedia', '$keterangan')";

//kondisi pengecekan apakah data berhasil dimasukkan atau tidak
if($connection->query($query)) {

    //redirect ke halaman index.php 
    header("location: index.php");

} else {

    //pesan error gagal insert data
    echo "Data Gagal Disimpan!";

}

?>