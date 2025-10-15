<?php
require_once 'controllers/FilmController.php';
$controller = new FilmController();
$films = $controller->index();
?>

<h2>Daftar Film</h2>
<a href="tambah_film.php">Tambah Film</a>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Genre</th>
        <th>Tahun</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>
    <?php while ($film = $films->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $film['id'] ?></td>
            <td><?= $film['title'] ?></td>
            <td><?= $film['genre'] ?></td>
            <td><?= $film['release_year'] ?></td>
            <td><?= $film['price'] ?></td>
            <td>
                <a href="edit_film.php?id=<?= $film['id'] ?>">Edit</a> | 
                <a href="hapus_film.php?id=<?= $film['id'] ?>">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
