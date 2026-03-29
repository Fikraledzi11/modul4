<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form method="post" action="input.php">
        NIM: <input type="text" name="nim" required><br>
        Nama: <input type="text" name="nama" required><br>
        Jurusan: <input type="text" name="jurusan" required><br>
        <button type="submit">Tambah Data</button>
    </form>

    <h2>Update Mahasiswa</h2>
    <form method="post" action="UPDATE.php">
        ID Mahasiswa: <input type="number" name="id" required><br>
        NIM Baru: <input type="text" name="nim" required><br>
        Nama Baru: <input type="text" name="nama" required><br>
        Jurusan Baru: <input type="text" name="jurusan" required><br>
        <button type="submit">Update</button>
    </form>

    <h2>Hapus Mahasiswa</h2>
    <form method="post" action="DELETE.php">
        ID Mahasiswa: <input type="number" name="id" required><br>
        <button type="submit">Hapus</button>
    </form>

    <h2>Daftar Mahasiswa</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM data_mahasiswa");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nim']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['jurusan']}</td>
                  </tr>";
        }
        
        $conn->close();
        ?>
    </table>
</body>
</html>