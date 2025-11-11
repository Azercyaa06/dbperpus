<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php">🏠 Home</a>
    <a href="anggota.php">👤 Anggota</a>
    <a href="buku.php">📘 Buku</a>
</div>

<div class="container">
<?php
// CREATE
if (isset($_POST['tambah'])) {
    $sql = "INSERT INTO anggota (nama, alamat, no_telp, tgl_daftar)
            VALUES (:nama, :alamat, :no_telp, :tgl)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $_POST['nama'],
        ':alamat' => $_POST['alamat'],
        ':no_telp' => $_POST['no_telp'],
        ':tgl' => date('Y-m-d')
    ]);
    header("Location: anggota.php");
    exit;
}

// DELETE
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM anggota WHERE id_anggota = :id");
    $stmt->execute([':id' => $_GET['hapus']]);
    header("Location: anggota.php");
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $sql = "UPDATE anggota SET nama=:nama, alamat=:alamat, no_telp=:no_telp WHERE id_anggota=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $_POST['nama'],
        ':alamat' => $_POST['alamat'],
        ':no_telp' => $_POST['no_telp'],
        ':id' => $_POST['id_anggota']
    ]);
    header("Location: anggota.php");
    exit;
}

// READ
$stmt = $pdo->query("SELECT * FROM anggota ORDER BY id_anggota DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>👤 CRUD Data Anggota (PDO)</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="text" name="alamat" placeholder="Alamat">
    <input type="text" name="no_telp" placeholder="No. Telepon">
    <button type="submit" name="tambah">Tambah</button>
</form>

<hr>

<table border="1" cellpadding="6">
<tr>
    <th>ID</th><th>Nama</th><th>Alamat</th><th>No. Telp</th><th>Tanggal Daftar</th><th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row['id_anggota'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['alamat'] ?></td>
    <td><?= $row['no_telp'] ?></td>
    <td><?= $row['tgl_daftar'] ?></td>
    <td>
        <a href="?edit=<?= $row['id_anggota'] ?>">Edit</a> |
        <a href="?hapus=<?= $row['id_anggota'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM anggota WHERE id_anggota = :id");
    $stmt->execute([':id' => $_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit):
?>
<hr>
<h3>Edit Anggota</h3>
<form method="POST">
    <input type="hidden" name="id_anggota" value="<?= $edit['id_anggota'] ?>">
    <input type="text" name="nama" value="<?= $edit['nama'] ?>">
    <input type="text" name="alamat" value="<?= $edit['alamat'] ?>">
    <input type="text" name="no_telp" value="<?= $edit['no_telp'] ?>">
    <button type="submit" name="update">Update</button>
</form>
<?php endif; } ?>

</div>

</body>
</html>


