<?php
include 'koneksi_dirga.php';

$query = mysqli_query($koneksi, "
    SELECT nilai_dirga.*, siswa_dirga.nama, mapel_dirga.nama_mapel
    FROM nilai_dirga
    JOIN siswa_dirga ON nilai_dirga.nis = siswa_dirga.nis
    JOIN mapel_dirga ON nilai_dirga.id_mapel = mapel_dirga.id_mapel
");

?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Nilai Siswa</title>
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
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard_dirga.php">dashboard</a>
        <a href="siswa_dirga.php">Data Siswa</a>
    </div>

    <h1>Data Nilai Siswa</h1>

    <div class="atas">
        <a href="tambah_dirga.php" class="btn tambah">Tambah Data</a>
    </div>

    <table>
        <tr>
            <th>ID Nilai</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Nama Mapel</th>
            <th>Nilai Tugas</th>
            <th>Nilai UTS</th>
            <th>Nilai UAS</th>
            <th>Nilai Akhir</th>
            <th>Deskripsi</th>
            <th>Semester</th>
            <th>Tahun Ajaran</th>
            <th>Aksi</th>
        </tr>

        <?php
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?php echo $data['id_nilai']; ?></td>
                    <td><?php echo $data['nis']; ?></td>
                    <td><?php echo $data['nama']; ?></td>
                    <td><?php echo $data['nama_mapel']; ?></td>
                    <td><?php echo $data['nilai_tugas']; ?></td>
                    <td><?php echo $data['nilai_uts']; ?></td>
                    <td><?php echo $data['nilai_uas']; ?></td>
                    <td><?php echo $data['nilai_akhir']; ?></td>
                    <td><?php echo $data['deskripsi']; ?></td>
                    <td><?php echo $data['semester']; ?></td>
                    <td><?php echo $data['tahun_ajaran']; ?></td>
                    <td>
                        <a class="btn edit" href="edit_dirga.php?id_nilai=<?php echo $data['id_nilai']; ?>">Edit</a>
                        <a class="btn hapus" href="delete_dirga.php?id_nilai=<?php echo $data['id_nilai']; ?>"
                            onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </tr>
                <?php
            }
        } ?>
    </table>

</body>

</html>