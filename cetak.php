<?php
require('fpdf.php');
include "koneksi_dirga.php";

if (!isset($_GET['nis']) || $_GET['nis'] == '') {
    die('NIS tidak dikirim');
}

function ketuntasan($nilai, $kkm){
    return ($nilai >= $kkm) ? 'Tuntas' : 'Belum';
}


$nis = mysqli_real_escape_string($koneksi, $_GET['nis']);

$querySiswa = mysqli_query($koneksi, "SELECT * FROM siswa_dirga WHERE nis='$nis'");
$siswa = mysqli_fetch_assoc($querySiswa);

$queryAbsensi = mysqli_query($koneksi, "SELECT * FROM absensi_dirga WHERE nis='$nis'");
$abs = mysqli_fetch_assoc($queryAbsensi);

if (!$siswa) {
    die('Data siswa tidak ditemukan');
}

if (!$abs) {
    die('Data siswa tidak ditemukan');
}

$nilai = mysqli_query($koneksi, "
    SELECT m.nama_mapel, n.nilai_tugas, n.nilai_uts, n.nilai_uas, n.nilai_akhir, n.deskripsi
    FROM nilai_dirga n
    JOIN mapel_dirga m ON n.id_mapel = m.id_mapel
    WHERE n.nis='$nis'
");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'RAPOR PESERTA DIDIK',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Semester Ganjil / Tahun Ajaran 2024/2025',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(40,8,'Nama',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$siswa['nama'],0,1);

$pdf->Cell(40,8,'NIS',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$siswa['nis'],0,1);

$pdf->Cell(40,8,'Nama Sekolah',0,0);
$pdf->Cell(100,8,':    SMKN 2 CIMAHI',0,1);

$pdf->Cell(40,8,'Alamat',0,0);
$pdf->Cell(100,8,':    Jalan Kamarung No.69, RT.2/RW.5',0,1);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(50,8,'Mata Pelajaran',1);
$pdf->Cell(25,8,'Nilai',1,0,'C');
$pdf->Cell(35,8,'Keterangan',1,1,'C');

$pdf->SetFont('Arial','',11);

if (mysqli_num_rows($nilai) > 0) {
    while($n = mysqli_fetch_assoc($nilai)) {
        $pdf->Cell(50,8,$n['nama_mapel'],1);
        $pdf->Cell(25,8,$n['nilai_akhir'],1,0,'C');
        $pdf->Cell(35,8,$n['deskripsi'],1,1,'C');
    }
} else {
    $pdf->Cell(170,8,'Belum ada nilai',1,1,'C');
}

$pdf->Ln(4);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'C. Ketidakhadiran',0,1);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(60,8,'Keterangan',1,0,'C');
$pdf->Cell(40,8,'Jumlah (Hari)',1,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(60,8,'Sakit',1);
$pdf->Cell(40,8,$abs['sakit'],1,1,'C');

$pdf->Cell(60,8,'Izin',1);
$pdf->Cell(40,8,$abs['izin'],1,1,'C');

$pdf->Cell(60,8,'Tanpa Keterangan',1);
$pdf->Cell(40,8,$abs['alfa'],1,1,'C');

$pdf->Ln(4);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'D. Catatan Wali Kelas',0,1);

$pdf->SetFont('Arial','',10);
$pdf->MultiCell(0,8,'Ananda menunjukkan perkembangan yang baik dan perlu meningkatkan kedisiplinan belajar.');

$pdf->Ln(6);
$pdf->SetFont('Arial','',10);

$pdf->Cell(60,8,'Mengetahui,',0,0,'C');
$pdf->Cell(70,8,'Orang Tua/Wali,',0,0,'C');
$pdf->Cell(60,8,'Wali Kelas,',0,1,'C');

$pdf->Ln(18);
$pdf->Cell(60,8,'Kepala Sekolah',0,0,'C');
$pdf->Cell(70,8,'_________________',0,0,'C');
$pdf->Cell(60,8,'_________________',0,1,'C');


$pdf->Output('I', 'Rapor_'.$siswa['nama'].'.pdf');
?>
