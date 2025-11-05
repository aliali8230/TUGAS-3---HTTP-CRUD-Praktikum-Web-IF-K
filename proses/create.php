<?php 
require "./koneksi.php";

$nama        = mysqli_real_escape_string($koneksi, $_POST["nama"]);
$email       = mysqli_real_escape_string($koneksi, $_POST["email"]);
$no_hp       = mysqli_real_escape_string($koneksi, $_POST["no_hp"]);
$password    = mysqli_real_escape_string($koneksi, $_POST["password"]);
$jurusan     = mysqli_real_escape_string($koneksi, $_POST["jurusan"]);
$gender      = mysqli_real_escape_string($koneksi, $_POST["gender"]);
$alasan      = mysqli_real_escape_string($koneksi, $_POST["alasan"]);

if (isset($_POST["minat_topik"])) {
    $minat_topik = implode(",", $_POST["minat_topik"]);
} else {
    $minat_topik = "";
}

if ($nama === '' || $email === '' || $password === '') {
    header('Location: ../form.php?error=required');
    exit;
}

$query = "INSERT INTO pendaftar (nama, email, no_hp, password, jurusan, minat_topik, gender, alasan)
          VALUES ('$nama', '$email', '$no_hp', '$password', '$jurusan', '$minat_topik', '$gender', '$alasan')";

if (mysqli_query($koneksi, $query)) {
    header("Location: ../index.php?msg=created");
} else {
    echo "Gagal menambah data: " . mysqli_error($koneksi);
}
?>




