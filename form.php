<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Formulir Pendaftar Akun</title>
</head>
<body class="bg-light">

    <nav class="navbar bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand mx-5">Kabar Kampus</a>
            <a href="index.php" class="btn btn-danger mx-5">Kembali</a>
        </div>
    </nav>

    <form action="proses/create.php" method="POST">
        <div class="p-4 w-75 bg-white mx-auto mt-4 rounded shadow-sm">
            <h2 class="text-center mt-3 mb-4">Formulir Pendaftar Akun</h2>
            <hr>

       
            <div class="d-flex gap-3">
                <div class="mb-3 w-50">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="mb-3 w-50">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
                </div>
            </div>

            <div class="d-flex gap-3">
                <div class="mb-3 w-50">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxx" required>
                </div>
                <div class="mb-3 w-50">
                    <label class="form-label">Password Akun</label>
                    <input type="password" class="form-control" name="password" placeholder="Minimal 8 karakter" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Jurusan</label>
                <select class="form-select" name="jurusan" required>
                    <option disabled selected value="">Pilih Jurusan..</option>
                    <option value="Informatika">Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Komputer">Teknik Komputer</option>
                    <option value="Geologi">Geologi</option>
                    <option value="Humas">Humas</option>
                </select>
            </div>

            <p class="mt-3 mb-1">Minat Topik (bisa lebih dari satu)</p>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Event Kampus" id="event">
                        <label class="form-check-label" for="event">Event Kampus</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Teknologi" id="teknologi">
                        <label class="form-check-label" for="teknologi">Teknologi</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Politik" id="politik">
                        <label class="form-check-label" for="politik">Politik</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Musik" id="musik">
                        <label class="form-check-label" for="musik">Musik</label>
                    </div>
                </div>
            </div>

 
            <p class="mt-3 mb-1">Jenis Kelamin</p>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Perempuan" id="perempuan" required>
                <label class="form-check-label" for="perempuan">Perempuan</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Laki-laki" id="laki">
                <label class="form-check-label" for="laki">Laki-laki</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Lainnya" id="lainnya">
                <label class="form-check-label" for="lainnya">Lainnya</label>
            </div>

            <p class="mt-3 mb-1">Alasan Bergabung</p>
            <div class="form-floating mb-4">
                <textarea class="form-control" name="alasan" placeholder="Tulis alasan Anda..." id="alasan" style="height: 100px"></textarea>
                <label for="alasan">Tulis di sini...</label>
            </div>

            <div class="d-flex gap-3 mt-3">
                <button type="submit" class="btn btn-primary w-75">Daftar Sekarang</button>
                <button type="reset" class="btn btn-danger w-25">Reset</button>
            </div>
        </div>   
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
</body>
</html>
