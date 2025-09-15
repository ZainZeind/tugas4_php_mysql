<?php
include "db.php";
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM mahasiswa WHERE id=$id");
$data = $result->fetch_assoc();
?>
<!doctype html>
<html>
<head><title>Edit Mahasiswa</title></head>
<body>
  <h1>Edit Mahasiswa</h1>
  <form method="post" action="update.php">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
    <p>NIM: <input type="text" name="nim" value="<?php echo $data['nim']; ?>"></p>
    <p>Nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>"></p>
    <p>Prodi: <input type="text" name="prodi" value="<?php echo $data['prodi']; ?>"></p>
    <button type="submit">Update</button>
  </form>
  <a href="index.php">Kembali</a>
</body>
</html>
