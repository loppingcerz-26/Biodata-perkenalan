<?php
// Biodata
$nama = "Alexandro Rambing";
$umur = 18;
$nim = "241011010015";
$jurusan = "Kimia";
$semester = 3;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Mahasiswa</title>
</head>
<body>
    <h2>Biodata Mahasiswa</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td><b>Nama</b></td>
            <td><?php echo $nama; ?></td>
        </tr>
        <tr>
            <td><b>Umur</b></td>
            <td><?php echo $umur; ?></td>
        </tr>
        <tr>
            <td><b>NIM</b></td>
            <td><?php echo $nim; ?></td>
        </tr>
        <tr>
            <td><b>Jurusan</b></td>
            <td><?php echo $jurusan; ?></td>
        </tr>
        <tr>
            <td><b>Semester</b></td>
            <td><?php echo $semester; ?></td>
        </tr>
    </table>
</body>
</html>