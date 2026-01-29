<?php
include 'koneksi_dirga.php';
$sqlDirgahayu = "SELECT nis, nama, tempat_lahir, tgl_lahir, alamat FROM siswa_dirga";
$result = $koneksi->query($sqlDirgahayu);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Data Siswa</title>
 <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            margin: 0;
        }

        .navbar {
            background-color: #333;
            padding: 15px;
        }

        .navbar a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        h1 {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #cccccc;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            color: white;
            border-radius: 3px;
            font-size: 14px;
        }

        .tambah {
            background-color: green;
        }

        .edit {
            background-color: blue;
        }

        .hapus {
            background-color: red;
        }

        .atas {
            text-align: center;
            margin-bottom: 10px;
        }

        .cetak {
            background-color: purple;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard_dirga.php">dashboard</a>
        <a href="nilai_dirga.php">Data Nilai</a>
    </div>
    <h1>Daftar Data Siswa</h1>
    <table>
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal lahir</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = mysqli_query($koneksi,"SELECT * FROM siswa_dirga");
        while($data = mysqli_fetch_array($query)){
        ?>
            <tr>
                <td><?php echo $data["nis"]; ?></td>
                <td><?php echo $data["nama"]; ?></td>
                <td><?php echo $data["tempat_lahir"]; ?></td>
                <td><?php echo $data["tgl_lahir"]; ?></td>
                <td><?php echo $data["alamat"]; ?></td>
                <td>
                        <a class="btn cetak" href="cetak.php?nis=<?php echo $data['nis']; ?>">Cetak</a>
                    </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>
