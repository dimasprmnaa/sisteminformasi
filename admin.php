<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Admin</title></head>
<body>

<h3>Upload Berita</h3>
<form action="upload.php" method="post" enctype="multipart/form-data">
<input name="judul" placeholder="Judul" required><br>
<select name="kategori">
<option>Umum</option>
<option>DKR Cihara</option>
<option>Kwartir Ranting Cihara</option>
</select><br>
<textarea name="isi" placeholder="Isi berita" required></textarea><br>
<input type="file" name="gambar" required><br>
<button type="submit">Upload</button>
</form>

<hr>

<h3>Daftar Berita</h3>
<?php
$q=mysqli_query($conn,"SELECT * FROM berita");
while($b=mysqli_fetch_assoc($q)){
?>
<p>
<?= $b['judul'] ?>
<a href="hapus.php?id=<?= $b['id'] ?>&g=<?= $b['gambar'] ?>" onclick="return confirm('Hapus?')">❌</a>
</p>
<?php } ?>

</body>
</html>