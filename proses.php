<?php

session_start();

$_SESSION['nama'] = $_POST['nama'];
$_SESSION['matrik'] = $_POST['matrik'];
$_SESSION['kursus'] = $_POST['kursus'];
$_SESSION['semester'] = $_POST['semester'];
$_SESSION['jantina'] = $_POST['jantina'];
$_SESSION['telefon'] = $_POST['telefon'];
$_SESSION['alamat'] = $_POST['alamat'];

header("Location: papar.php");
exit();

?>