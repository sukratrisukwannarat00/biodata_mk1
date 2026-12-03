<!DOCTYPE html>
<html>
<head>
    <title>Borang Biodata Pelajar</title>
</head>
<body>

    <h2>BORANG BIODATA PELAJAR</h2>

    <form action="proses.php" method="POST">

        Nama:
        <input type="text" name="nama" required>
        <br><br>

        No. Matrik:
        <input type="text" name="matrik" required>
        <br><br>

        Kursus:
        <input type="text" name="kursus" required>
        <br><br>

        Semester:
        <input type="text" name="semester" required>
        <br><br>

        Jantina:
        <select name="jantina">
            <option value="Lelaki">Lelaki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        <br><br>

        No. Telefon:
        <input type="text" name="telefon" required>
        <br><br>

        Alamat:
        <textarea name="alamat" required></textarea>
        <br><br>

        <button type="submit">Hantar</button>

    </form>

</body>
</html>