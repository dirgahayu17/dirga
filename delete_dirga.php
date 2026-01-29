<?php
include ('koneksi_dirga.php');

if (isset($_GET['id_nilai'])) {
    $id_nilai = $_GET['id_nilai'];
    $sql_delete = "DELETE FROM nilai_dirga WHERE id_nilai='$id_nilai'";
    $query_delete = mysqli_query($koneksi, $sql_delete);

if ($query_delete) {
        echo "<script> alert ('Data berhasil dihapus!');
            window.location = 'nilai_dirga.php';</script>";
    } else {
       echo "<script> alert ('Gagal menghapus data: ')" . $koneksi->error;
    }
}
?>