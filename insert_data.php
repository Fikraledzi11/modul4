<?php
$host ="localhost";
$username = "root";
$password = "";
$database = "modul4";

$conn = new mysqli(hostname: $host, username: $username, password: $password, database: $database);

if ($conn->connect_error){
    die("Koneksi gagal: ". $conn->connect_error);
}else{
    $nim = "123456789";
    $nama = "Budi Santoso";
    $jurusan = "Teknik informatika";

    $sql = "INSERT INTO data_mahasiswa (NIM, Nama, Jurusan) VALUES(?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss",$nim,$nama,$jurusan);

    if ($stmt->execute()){
        echo"data berhasil di tambahkan";
    } else {
        echo $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>