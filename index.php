<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Informasi DKR Cihara</title>
<style>
body{font-family:Arial;background:#f2f4f8}
.card{background:#fff;padding:15px;margin:15px;border-radius:12px}
img{max-width:100%;border-radius:10px}
</style>
</head>
<body>

<h2>Sistem Informasi DKR Cihara</h2>
<a href="admin.php">Login Admin</a>

<?php
$q = mysqli_query($conn,"SELECT * FROM berita ORDER BY tanggal DESC");
while($b=mysqli_fetch_assoc($q)){
?>
<div class="card">
  <h3><?= $b['judul'] ?></h3>
  <small><?= $b['kategori'] ?> | <?= $b['tanggal'] ?></small><br><br>
  <img src="uploads/<?= $b['gambar'] ?>">
  <p><?= nl2br($b['isi']) ?></p>
</div>
<?php } ?>

</body>
</html>