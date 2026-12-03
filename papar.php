<?php
session_start();

function papar($data) {
    return htmlspecialchars($data);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>
<body>

    <h2>BIODATA PELAJAR</h2>

    Nama: <?php echo papar($_SESSION['nama']); ?>
    <br><br>

    No. Matrik: <?php echo papar($_SESSION['matrik']); ?>
    <br><br>

    Kursus: <?php echo papar($_SESSION['kursus']); ?>
    <br><br>

    Semester: <?php echo papar($_SESSION['semester']); ?>
    <br><br>

    Jantina: <?php echo papar($_SESSION['jantina']); ?>
    <br><br>

    No. Telefon: <?php echo papar($_SESSION['telefon']); ?>
    <br><br>

    Alamat: <?php echo papar($_SESSION['alamat']); ?>
    <br><br>

    <a href="index.php">Kembali ke Borang</a>

</body>
</html>