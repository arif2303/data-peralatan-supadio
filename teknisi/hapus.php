<?php

include('koneksi.php');

//get id
$id = $_GET['id'];

$query = "DELETE FROM teknisi1 WHERE id_alat = '$id'";

if($connection->query($query)) {
    header("location: index.php");
} else {
    echo "DATA GAGAL DIHAPUS!";
}

?>