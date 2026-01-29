<?php
include 'koneksi_dirga.php';

$qSiswa = mysqli_query($koneksi, "SELECT COUNT(*) AS total_siswa FROM siswa_dirga");
$dSiswa = mysqli_fetch_array($qSiswa);

$qKelas = mysqli_query($koneksi, "SELECT COUNT(*) AS total_kelas FROM kelas_dirga");
$dKelas = mysqli_fetch_array($qKelas);

$qNilai = mysqli_query($koneksi, "SELECT COUNT(DISTINCT nis) AS sudah_nilai FROM nilai_dirga");
$dNilai = mysqli_fetch_array($qNilai);

$belumNilai = $dSiswa['total_siswa'] - $dNilai['sudah_nilai'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
        }

        .container {
            width: 80%;
            margin: auto;
            display: flex;
            justify-content: space-around;
            margin-top: 30px;
        }

        .box {
            width: 30%;
            background-color: white;
            border: 1px solid #ccc;
            text-align: center;
            padding: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .box:hover {
            background-color: #eaeaea;
        }

        .box h2 {
            margin: 0;
            font-size: 40px;
        }

        .box p {
            margin-top: 5px;
            font-size: 16px;
        }

        .box a {
            text-decoration: none;
            color: black;
            display: block;
        }
    </style>
</head>
<body>

<h1>Dashboard</h1>

<div class="container">
    <div class="box">
        <a href="siswa_dirga.php">
            <h2><?= $dSiswa['total_siswa']; ?></h2>
            <p>Jumlah Siswa</p>
        </a>
    </div>

    <div class="box">
            <h2><?= $dKelas['total_kelas']; ?></h2>
            <p>Jumlah Kelas</p>
        </a>
    </div>

    <div class="box">
        <a href="nilai_dirga.php">
            <h2><?= $dNilai['sudah_nilai']; ?> / <?= $dSiswa['total_siswa']; ?></h2>
            <p>Status Pengisian Nilai</p>
        </a>
    </div>
</div>

</body>
</html>
