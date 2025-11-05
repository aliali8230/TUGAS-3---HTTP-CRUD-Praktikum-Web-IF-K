<?php 
require "./koneksi.php";

$id          = $_POST["id"];
$nama        = mysqli_real_escape_string($koneksi, $_POST["nama"]);
$email       = mysqli_real_escape_string($koneksi, $_POST["email"]);
$no_hp       = mysqli_real_escape_string($koneksi, $_POST["no_hp"]);
$jurusan     = mysqli_real_escape_string($koneksi, $_POST["jurusan"]);
$gender      = mysqli_real_escape_string($koneksi, $_POST["gender"]);
$alasan      = mysqli_real_escape_string($koneksi, $_POST["alasan"]);

if (isset($_POST["minat_topik"])) {
    $minat_topik = implode(",", $_POST["minat_topik"]);
} else {
    $minat_topik = "";
}

if (!empty($_POST["password"])) {
    $hashed = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $query = "UPDATE pendaftar 
              SET nama='$nama', email='$email', no_hp='$no_hp', password='$hashed', 
                  jurusan='$jurusan', minat_topik='$minat_topik', gender='$gender', alasan='$alasan'
              WHERE id='$id'";
} else {
    $query = "UPDATE pendaftar 
              SET nama='$nama', email='$email', no_hp='$no_hp',
                  jurusan='$jurusan', minat_topik='$minat_topik', gender='$gender', alasan='$alasan'
              WHERE id='$id'";
}

if (mysqli_query($koneksi, $query)) {
    header("Location: ../index.php?msg=updated");
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>
