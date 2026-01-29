<!DOCTYPE html>
<html>

<head>
    <title>Tambah Data</title>

    <?php
    include "koneksi_dirga.php";
    $query_dirga = mysqli_query(
        $koneksi,
        "SELECT id_nilai FROM nilai_dirga
        ORDER BY id_nilai  DESC LIMIT 1"
    );
    $data_dirga = mysqli_fetch_assoc($query_dirga);
    if ($data_dirga) {
        $no = (int) substr($data_dirga['id_nilai'], 2, 3);
        $no++;
    } else {
        $no = 1;
    }
    $id_nilai = "NP" . str_pad($no, 3, "0", STR_PAD_LEFT);
    ?>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: #f9f9f9;
            padding: 20px;
            color: #333;
        }

        form {
            max-width: 500px;
            margin: 30px auto;
            background: #fff;
            padding: 20px 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px 6px;
        }

        td:first-child {
            width: 35%;
            font-weight: 500;
        }

        input[type="number"],
        input[type="text"],
        select {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #555;
        }

        input[type="submit"] {
            background: #007bff;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        a {
            display: block;
            max-width: 500px;
            margin: 15px auto;
            color: #007bff;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {

            form,
            a {
                width: 95%;
            }

            td:first-child {
                width: 40%;
            }
        }
    </style>

    <?php

    if (isset($_POST['simpan'])) {
        $nis = $_POST['nis'];
        $id_mapel = $_POST['id_mapel'];
        $nilai_tugas = $_POST['nilai_tugas'];
        $nilai_uts = $_POST['nilai_uts'];
        $nilai_uas = $_POST['nilai_uas'];
        $semester = $_POST['semester'];
        $tahun_ajaran = $_POST['tahun_ajaran'];

        $nilai_akhir = ($nilai_tugas * 0.3) + ($nilai_uts * 0.3) + ($nilai_uas * 0.4);

        if ($nilai_akhir >= 85) {
            $deskripsi = "Sangat Baik";
        } elseif ($nilai_akhir >= 70) {
            $deskripsi = "Baik";
        } elseif ($nilai_akhir >= 55) {
            $deskripsi = "Cukup";
        } else {
            $deskripsi = "Perlu Bimbingan";
        }

        $query = mysqli_query($koneksi, "
        INSERT INTO nilai_dirga 
        (id_nilai, nis, id_mapel, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, deskripsi, semester, tahun_ajaran)
        VALUES
        ('$id_nilai', '$nis','$id_mapel','$nilai_tugas','$nilai_uts','$nilai_uas','$nilai_akhir','$deskripsi','$semester','$tahun_ajaran')
    ");

        if ($query) {
            echo "<script>alert('Data berhasil ditambahkan');window.location='nilai_dirga.php';</script>";
        } else {
            echo "<script>alert('Data gagal ditambahkan');</script>";
        }
    }
    ?>


    <form method="post">
        <table>

            <tr>
                <td>NIS</td>
                <td>
                    <select name="nis" required>
                        <option value="">-- Pilih Nis Siswa --</option>
                        <?php
                        $siswa = mysqli_query($koneksi, "SELECT nis FROM siswa_dirga");
                        while ($row = mysqli_fetch_assoc($siswa)) {
                            echo "<option value='{$row['nis']}'>{$row['nis']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Mata Pelajaran</td>
                <td>
                    <select name="id_mapel" required>
                        <option value="">-- Pilih Mapel --</option>
                        <?php
                        $mapel = mysqli_query($koneksi, "SELECT id_mapel, nama_mapel FROM mapel_dirga");
                        while ($m = mysqli_fetch_assoc($mapel)) {
                            echo "<option value='{$m['id_mapel']}'>{$m['nama_mapel']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nilai Tugas</td>
                <td><input type="number" name="nilai_tugas" required></td>
            </tr>
            <tr>
                <td>Nilai UTS</td>
                <td><input type="number" name="nilai_uts" required></td>
            </tr>
            <tr>
                <td>Nilai UAS</td>
                <td><input type="number" name="nilai_uas" required></td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>
                    <select name="semester" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>
                    <select name="tahun_ajaran" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        <option value="2023/2024">2023/2024</option>
                        <option value="2024/2025">2024/2025</option>
                        <option value="2025/2026">2025/2026</option>
                        <option value="2026/2027">2026/2027</option>
                        <option value="2027/2028">2027/2028</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="simpan" value="Simpan"></td>
            </tr>
        </table>
    </form>

    <a href="nilai_dirga.php">← Kembali ke Daftar Nilai</a>