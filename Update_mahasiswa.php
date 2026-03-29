<!DOCTYPE html>
<html lang="en">
<head>
    <title>Form input data mahasisawa</title>
</head>
<body>
    <h2>update data mahasiswa</h2>    
    <form method="post" action="UPDATE.php">
        <label for="id">id mahasiswa</label>
        <input type="number" name="id" required><br><br>

        <label for="nim">NIM baru:</label>
        <input type="text" id="nim" name="nim" required><br><br>

        <label for="Nama">NAMA baru:</label>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="jurusan">JURUSAN baru:</label>
        <input for="text" id="jurusan" name="jurusan" required><br><br>

        <button type="submit">update</button>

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


</form>
</body>
</html>