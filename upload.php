<?php
include "db.php";

$judul=$_POST['judul'];
$kategori=$_POST['kategori'];
$isi=$_POST['isi'];

$gambar = time()."_".$_FILES['gambar']['name'];
move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$gambar);

mysqli_query($conn,"INSERT INTO berita (judul,kategori,isi,gambar)
VALUES ('$judul','$kategori','$isi','$gambar')");

header("Location: admin.php");
?>