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
    $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok)
            VALUES (:judul, :penulis, :penerbit, :tahun, :stok)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':judul' => $_POST['judul'],
        ':penulis' => $_POST['penulis'],
        ':penerbit' => $_POST['penerbit'],
        ':tahun' => $_POST['tahun'],
        ':stok' => $_POST['stok']
    ]);
    header("Location: buku.php");
    exit;
}

// DELETE
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM buku WHERE id_buku = :id");
    $stmt->execute([':id' => $_GET['hapus']]);
    header("Location: buku.php");
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $sql = "UPDATE buku SET judul=:judul, penulis=:penulis, penerbit=:penerbit, 
            tahun_terbit=:tahun, stok=:stok WHERE id_buku=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':judul' => $_POST['judul'],
        ':penulis' => $_POST['penulis'],
        ':penerbit' => $_POST['penerbit'],
        ':tahun' => $_POST['tahun'],
        ':stok' => $_POST['stok'],
        ':id' => $_POST['id_buku']
    ]);
    header("Location: buku.php");
    exit;
}

// READ
$stmt = $pdo->query("SELECT * FROM buku ORDER BY id_buku DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>📗 CRUD Data Buku (PDO)</h2>

<form method="POST">
    <input type="text" name="judul" placeholder="Judul Buku" required>
    <input type="text" name="penulis" placeholder="Penulis">
    <input type="text" name="penerbit" placeholder="Penerbit">
    <input type="number" name="tahun" placeholder="Tahun">
    <input type="number" name="stok" placeholder="Stok">
    <button type="submit" name="tambah">Tambah Buku</button>
</form>

<hr>

<table border="1" cellpadding="6">
<tr>
    <th>ID</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row['id_buku'] ?></td>
    <td><?= $row['judul'] ?></td>
    <td><?= $row['penulis'] ?></td>
    <td><?= $row['penerbit'] ?></td>
    <td><?= $row['tahun_terbit'] ?></td>
    <td><?= $row['stok'] ?></td>
    <td>
        <a href="?edit=<?= $row['id_buku'] ?>">Edit</a> | 
        <a href="?hapus=<?= $row['id_buku'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php
// FORM EDIT
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM buku WHERE id_buku = :id");
    $stmt->execute([':id' => $_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit):
?>
<hr>
<h3>Edit Buku</h3>
<form method="POST">
    <input type="hidden" name="id_buku" value="<?= $edit['id_buku'] ?>">
    <input type="text" name="judul" value="<?= $edit['judul'] ?>">
    <input type="text" name="penulis" value="<?= $edit['penulis'] ?>">
    <input type="text" name="penerbit" value="<?= $edit['penerbit'] ?>">
    <input type="number" name="tahun" value="<?= $edit['tahun_terbit'] ?>">
    <input type="number" name="stok" value="<?= $edit['stok'] ?>">
    <button type="submit" name="update">Update</button>
</form>
<?php endif; } ?>
</div>

</body>
</html>



