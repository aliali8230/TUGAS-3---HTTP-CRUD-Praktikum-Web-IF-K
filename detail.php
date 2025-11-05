<?php 
require "./proses/koneksi.php";
$id = $_GET["id"];
$data = mysqli_query($koneksi, "SELECT * FROM pendaftar WHERE id = '$id'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pendaftar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-body-secondary">
        <div class="container-fluid mx-5">
          <a class="navbar-brand fw-medium">Kabar Kampus</a>
          <a href="form.php"class="btn btn-success" type="submit">Form Pendaftaran</a>
          </form>
        </div>
      </nav>
<div class="container py-5">
  <div class="card shadow-sm p-4 bg-body-secondary">
    <h4>Data Pendaftar</h4>
    <p>ID: <?= htmlspecialchars($row["id"]) ?></p>
    <p>Nama: <?= htmlspecialchars($row["nama"]) ?></p>
    <p>Email: <?= htmlspecialchars($row["email"]) ?></p>
    <p>No HP: <?= htmlspecialchars($row["no_hp"]) ?></p>
    <p>Password: <?= htmlspecialchars($row["password"]) ?></p>
    <p>Jurusan: <?= htmlspecialchars($row["jurusan"]) ?></p>
    <p>Gender: <?= htmlspecialchars($row["gender"]) ?></p>
    <p>Minat Topik: <?= $row["minat_topik"] ? htmlspecialchars($row["minat_topik"]) : "-" ?></p>
    <p>Alasan: <?= htmlspecialchars($row["alasan"]) ?></p>
  </div>
  <a href="index.php" class="btn btn-dark mt-3">Kembali ke dashboard</a>
</div>
</body>
</html>
