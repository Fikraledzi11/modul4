<!DOCTYPE html>
<html lang="en">
<head>
    <title>Form input data mahasisawa</title>
</head>
<body>
    <h2>Input data mahasiswa</h2>    
    <form method="post" action="UPDATE.php">
        <label for="nim">NIM:</label>
        <input type="text" id="nim" name="nim" required><br><br>

        <label for="Nama">NAMA:</label>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="jurusan">JURUSAN:</label>
        <input for="text" id="jurusan" name="jurusan" required><br><br>

        <button type="submit">Tambah data</button>
</form>
</body>
</html>