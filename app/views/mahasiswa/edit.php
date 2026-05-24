<?php
// app/views/mahasiswa/edit.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="/project_mvc_a122407201/assets/css/style.css">
</head>
<body>

<h2>Edit Mahasiswa</h2>

<form method="POST" action="index.php?action=update">
    <input type="hidden" name="nim" value="<?= htmlspecialchars($mahasiswa['nim']) ?>">

    <div class="form-group">
        <label>NIM:</label>
        <input type="text" value="<?= htmlspecialchars($mahasiswa['nim']) ?>" disabled>
        <p class="note">NIM tidak bisa diubah (Primary Key)</p>
    </div>

    <div class="form-group">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($mahasiswa['nama']) ?>" required>
    </div>

    <div class="form-actions">
        <input type="submit" value="Simpan Perubahan" class="btn btn-primary">
        <a href="index.php?action=index" class="btn btn-secondary">Batal</a>
    </div>

</form>

</body>
</html>
