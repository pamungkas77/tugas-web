<?php 
include "koneksi.php";
$nim = $_GET['nim'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Data Mahasiswa</h2>
<a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

<form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= $d['nama']; ?>">
    </div>

    <div class="mb-3">
        <label>Prodi</label>
        <input type="text" name="prodi" class="form-control" value="<?= $d['prodi']; ?>">
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= $d['alamat']; ?></textarea>
    </div>

    <div class="mb-3">
        <label>Gambar Lama</label><br>
        <img src="gambar/<?= $d['gambar']; ?>" width="80">
    </div>

    <div class="mb-3">
        <label>Gambar Baru</label>
        <input type="file" name="gambar" class="form-control">
    </div>

    <button type="submit" name="update" class="btn btn-warning">Update</button>

</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $alamat = $_POST['alamat'];

    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/" . $gambar);
    } else {
        $gambar = $d['gambar'];
    }

    mysqli_query($koneksi, "UPDATE mahasiswa SET 
        nama='$nama',
        prodi='$prodi',
        alamat='$alamat',
        gambar='$gambar'
        WHERE nim='$nim'
    ");

    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
}
?>

</body>
</html>
