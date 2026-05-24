<?php
// app/views/mahasiswa/create.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="/project_mvc_a122407201/assets/css/style.css">
</head>
<body>

<h2>Tambah Mahasiswa</h2>

<form method="POST" action="index.php?action=store">

    <div class="form-group">
        <label>NIM:</label>
        <input type="text" name="nim" required>
    </div>

    <div class="form-group">
        <label>Nama:</label>
        <input type="text" name="nama" required>
    </div>

    <div class="form-actions">
        <input type="submit" value="Simpan" class="btn btn-primary">
        <a href="index.php?action=index" class="btn btn-secondary">Batal</a>
    </div>

</form>

</body>
</html>
