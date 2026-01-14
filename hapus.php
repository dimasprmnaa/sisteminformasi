<?php
include "db.php";

$id=$_GET['id'];
$g=$_GET['g'];

unlink("uploads/".$g);
mysqli_query($conn,"DELETE FROM berita WHERE id='$id'");

header("Location: admin.php");
?>