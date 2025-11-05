<?php 
require "./proses/koneksi.php";
$result = mysqli_query($koneksi, "SELECT * FROM pendaftar ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pendaftar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar bg-body-secondary">
        <div class="container-fluid mx-5">
          <a class="navbar-brand fw-medium">Kabar Kampus</a>
          <a href="form.php"class="btn btn-success" type="submit">Form Pendaftaran</a>
          </form>
        </div>
      </nav>
      <h2 class="mt-3 mb-3 mx-5">Dashboard Pendaftaran</h2>
  <table class="table mx-5">
    <thead>
      <tr>
        <th>ID</th>  
        <th>Nama</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Jurusan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      if (mysqli_num_rows($result) > 0){
        $no = 1;
        while($row = mysqli_fetch_assoc($result)){ ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['no_hp']) ?></td>
            <td><?= htmlspecialchars($row['jurusan']) ?></td>
            <td>
              <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i></a>
              <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
              <a href="./proses/delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
      <?php } } else { ?>
          <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
