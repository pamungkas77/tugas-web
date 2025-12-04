<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2 class="mb-3">Data Mahasiswa</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Data</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Alamat</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
    while ($d = mysqli_fetch_array($data)) {
    ?>
    <tr>
        <td><?= $d['nim']; ?></td>
        <td><?= $d['nama']; ?></td>
        <td><?= $d['prodi']; ?></td>
        <td><?= $d['alamat']; ?></td>
        <td><img src="gambar/<?= $d['gambar']; ?>" width="70"></td>
        <td>
            <a href="edit.php?nim=<?= $d['nim']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?nim=<?= $d['nim']; ?>" onclick="return confirm('Yakin mau hapus?');" class="btn btn-danger btn-sm">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
