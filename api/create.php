<?php
include 'db.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_telp = $_POST['no_telp'];

$sql = "INSERT INTO tb_mahasiswa (nim, nama, alamat, no_telp) VALUES ('$nim', '$nama', '$alamat', '$no_telp')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
