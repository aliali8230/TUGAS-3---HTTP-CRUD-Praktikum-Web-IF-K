<?php 
require "./koneksi.php";

$id = $_GET["id"];
$query = "DELETE FROM pendaftar WHERE id = '$id'";

if (mysqli_query($koneksi, $query)) {
    header("Location: ../index.php?msg=deleted");
} else {
    echo "Gagal hapus data: " . mysqli_error($koneksi);
}
?>
