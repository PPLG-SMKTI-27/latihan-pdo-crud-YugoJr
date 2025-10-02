<?php
require_once "Pelanggan.php";
$pelanggan = new Pelanggan();

if (isset($_POST['tambah'])) {
    $pelanggan->tambah($_POST['nama'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $pelanggan->update($_POST['id'], $_POST['nama'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $pelanggan->hapus($_GET['hapus']);
    header("Location: index.php");
    exit;
}

$data = $pelanggan->tampil();
$edit = null;
if (isset($_GET['edit'])) {
    $edit = $pelanggan->getById($_GET['edit']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Pelanggan</title>
</head>
<body>
    <h2>Form Pelanggan</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= $edit['id_pelanggan'] ?? '' ?>">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $edit['nama'] ?? '' ?>" required><br>
        <label>Alamat:</label><br>
        <input type="text" name="alamat" value="<?= $edit['alamat'] ?? '' ?>"><br>
        <label>Telepon:</label><br>
        <input type="text" name="telepon" value="<?= $edit['telepon'] ?? '' ?>"><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $edit['email'] ?? '' ?>"><br><br>
        <?php if ($edit): ?>
            <button type="submit" name="update">Update</button>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah</button>
        <?php endif; ?>
    </form>

    <h2>Data Pelanggan</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Email</th><th>Aksi</th>
        </tr>
        <?php foreach ($data as $row): ?>
        <tr>
            <td><?= $row['id_pelanggan'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['alamat'] ?></td>
            <td><?= $row['telepon'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="?edit=<?= $row['id_pelanggan'] ?>">Edit</a> |
                <a href="?hapus=<?= $row['id_pelanggan'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>