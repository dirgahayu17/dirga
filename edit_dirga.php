<?php
include('koneksi_dirga.php');

$id_nilai = $nis = $id_mapel = $nilai_tugas = $nilai_uts = $nilai_uas = '';
$deskripsi = $semester = $tahun_ajaran = '';

if (isset($_GET['id_nilai'])) {
    $id_nilai = mysqli_real_escape_string($koneksi, $_GET['id_nilai']);
    $result = mysqli_query($koneksi, "SELECT * FROM nilai_dirga WHERE id_nilai = '$id_nilai'");

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $id_nilai = $data['id_nilai'];
        $nis = $data['nis'];
        $id_mapel = $data['id_mapel'];
        $nilai_tugas = $data['nilai_tugas'];
        $nilai_uts = $data['nilai_uts'];
        $nilai_uas = $data['nilai_uas'];
        $deskripsi = $data['deskripsi'];
        $semester = $data['semester'];
        $tahun_ajaran = $data['tahun_ajaran'];
    } else {
        echo "<script>alert('Data tidak ditemukan');window.location='nilai_dirga.php';</script>";
        exit;
    }
}

if (isset($_POST['simpan'])) {
    $id_nilai = isset($_POST['id_nilai']) ? mysqli_real_escape_string($koneksi, $_POST['id_nilai']) : 0;
    $nis = intval($_POST['nis']);
    $id_mapel = intval($_POST['id_mapel']);
    $nilai_tugas = floatval($_POST['nilai_tugas']);
    $nilai_uts = floatval($_POST['nilai_uts']);
    $nilai_uas = floatval($_POST['nilai_uas']);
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

    if ($id_nilai > 0) {

        $query = mysqli_query($koneksi, "
            UPDATE nilai_dirga SET
                nilai_tugas = $nilai_tugas,
                nilai_uts = $nilai_uts,
                nilai_uas = $nilai_uas,
                nilai_akhir = $nilai_akhir,
                deskripsi = '$deskripsi',
                semester = '$semester',
                tahun_ajaran = '$tahun_ajaran'
            WHERE id_nilai = '$id_nilai'
        ");
        $msg = 'diperbarui';
    } else {

        $query = mysqli_query($koneksi, "
            INSERT INTO nilai_dirga
            (id_nilai, nis, id_mapel, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, deskripsi, semester, tahun_ajaran)
            VALUES
            ($id_nilai, $nis, $id_mapel, $nilai_tugas, $nilai_uts, $nilai_uas, $nilai_akhir, '$deskripsi', '$semester', '$tahun_ajaran')
        ");
        $msg = 'disimpan';
    }

    if ($query) {
        echo "<script>alert('Data berhasil $msg');window.location='nilai_dirga.php';</script>";
        exit;
    } else {
        $error = mysqli_error($koneksi);
        echo "<script>alert('Gagal menyimpan data: $error');</script>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Form Nilai Siswa</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f6f8;
            padding: 20px;
        }

        form {
            width: 520px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px 6px;
            vertical-align: middle;
        }

        td:first-child {
            width: 35%;
            font-weight: bold;
            color: #333;
        }

        input[type="number"],
        input[type="text"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            transition: 0.2s;
        }

        input[readonly] {
            background: #f1f1f1;
            cursor: not-allowed;
        }

        input:focus {
            border-color: #007bff;
        }

        .btn-container {
            text-align: right;
        }

        input[type="submit"] {
            background: #007bff;
            color: #fff;
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        .back-link {
            display: block;
            width: 520px;
            margin: 15px auto;
            text-align: left;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {

            form,
            .back-link {
                width: 95%;
            }

            td:first-child {
                width: 40%;
            }
        }
    </style>
</head>

<body>

    <form method="post">
        <table>
            <tr>
                <td>ID Nilai</td>
                <td><input type="text" readonly name="id_nilai" value="<?php echo htmlspecialchars($id_nilai); ?>"></td>
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="number" readonly name="nis" value="<?php echo htmlspecialchars($nis); ?>"></td>
            </tr>
            <tr>
                <td>Mata Pelajaran</td>
                <td><input type="number" readonly name="id_mapel" value="<?php echo htmlspecialchars($id_mapel); ?>">
                </td>
            </tr>
            <tr>
                <td>Nilai Tugas</td>
                <td><input type="number" name="nilai_tugas" value="<?php echo htmlspecialchars($nilai_tugas); ?>"
                        required></td>
            </tr>
            <tr>
                <td>Nilai UTS</td>
                <td><input type="number" name="nilai_uts" value="<?php echo htmlspecialchars($nilai_uts); ?>" required>
                </td>
            </tr>
            <tr>
                <td>Nilai UAS</td>
                <td><input type="number" name="nilai_uas" value="<?php echo htmlspecialchars($nilai_uas); ?>" required>
                </td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>
                    <select name="semester" required style="width:100%; padding:8px; border-radius:6px;">

                        <option value="Ganjil" <?php if ($semester == 'Ganjil')
                            echo 'selected'; ?>>Ganjil</option>
                        <option value="Genap" <?php if ($semester == 'Genap')
                            echo 'selected'; ?>>Genap</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Tahun Ajaran</td>
                <td>
                    <select name="tahun_ajaran" required style="width:100%; padding:8px; border-radius:6px;">

                        <?php
                        $start = 2022;
                        $end = 2028;
                        for ($i = $start; $i <= $end; $i++) {
                            $ta = $i . '/' . ($i + 1);
                            $selected = ($tahun_ajaran == $ta) ? 'selected' : '';
                            echo "<option value='$ta' $selected>$ta</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td></td>
                <td class="btn-container">
                    <input type="submit" name="simpan"
                        value="<?php echo isset($_GET['id_nilai']) ? 'Perbarui' : 'Simpan'; ?>">
                </td>
            </tr>
        </table>
    </form>

    <a href="nilai_dirga.php" class="back-link">← Kembali ke Daftar Nilai</a>

</body>

</html>