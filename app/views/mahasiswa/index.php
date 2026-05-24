<?php
// app/views/mahasiswa/index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="/project_mvc_a122407201/assets/css/style.css">
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="index.php?action=create" class="btn btn-primary">+ Tambah Mahasiswa</a>

<br><br>

<?php if (empty($data)): ?>
    <p class="empty">Belum ada data mahasiswa.</p>
<?php else: ?>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($data as $mhs): ?>
        <tr>
            <td><?= htmlspecialchars($mhs['nim']) ?></td>
            <td><?= htmlspecialchars($mhs['nama']) ?></td>
            <td>
                <a href="index.php?action=edit&nim=<?= $mhs['nim'] ?>" class="btn btn-warning">Edit</a>
                <a href="index.php?action=delete&nim=<?= $mhs['nim'] ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
