<?php
$host ="localhost";
$username = "root";
$password = "";
$database = "modul4";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error){
    die("Koneksi gagal: ". $conn->connect_error);
}else{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nim = $_POST["nim"];
        $nama = $_POST["nama"];
        $jurusan = $_POST["jurusan"];

        $sql = "INSERT INTO data_mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nim, $nama, $jurusan);

        if ($stmt->execute()) {
            echo "data berhasil di tambahkan";
            header("location: form_input.php");
            exit();
        }else {
            echo "<P>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}

$conn->close();
?>