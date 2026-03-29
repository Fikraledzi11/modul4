<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus mahasiswa</title>
</head>
<body>
    <h2>Hapus mahasiswa</h2>
    <form method="post" action="DELETE.php">
        <label for="id">ID mahasiswa:</label>
        <input type="number" name="id" required><br><br>

        <button type="submit">hapus</button>

          <h2>Daftar mahasiswa</h2>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php include 'SELECT.php'; ?>
        </tbody>
    </table>

    <br>
    <button onclick="location.href='SELECT.php'">tambah data</button>
    <button onclick="location.href='UPDATE.php'">Update data</button>
    <button onclick="location.href='DELETE.php'">hapus data<button>

</body>
    </form>
</body>
</html>