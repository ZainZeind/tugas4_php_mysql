<?php
include "db.php";

$nim  = $_POST['nim'];
$nama = $_POST['nama'];
$prodi= $_POST['prodi'];

$sql = "INSERT INTO mahasiswa (nim,nama,prodi) VALUES ('$nim','$nama','$prodi')";
if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
