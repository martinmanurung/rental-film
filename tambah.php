<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Film</title>
</head>
<body>
    <h2>Tambah Film</h2>
    <form method="POST">
        Judul: <input type="text" name="judul" required><br><br>
        Genre: <input type="text" name="genre"><br><br>
        Tahun: <input type="number" name="tahun"><br><br>
        Rating: <input type="number" step="0.1" name="rating"><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $judul = $_POST['judul'];
        $genre = $_POST['genre'];
        $tahun = $_POST['tahun'];
        $rating = $_POST['rating'];

        mysqli_query($conn, "INSERT INTO film (judul, genre, tahun, rating)
                             VALUES ('$judul', '$genre', '$tahun', '$rating')");
        echo "<script>alert('Data berhasil ditambahkan');window.location='index.php';</script>";
    }
    ?>
</body>
</html>
