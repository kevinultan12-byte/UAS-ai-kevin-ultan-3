<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

require_once 'config/koneksi.php';
require_once 'library/fpdf/fpdf.php';

$query = "SELECT u.nama_lengkap, m.nim, m.jurusan, m.angkatan 
          FROM users u 
          LEFT JOIN mahasiswa m ON u.id_user = m.id_user 
          WHERE u.role = 'mahasiswa' 
          ORDER BY m.nim ASC";
$stmt = $pdo->query($query);
$mahasiswa = $stmt->fetchAll();

class PDF_Mahasiswa extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 7, 'LAPORAN DATA MAHASISWA PESERTA MAGANG', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Daftar Administrasi Akun dan Profil Akademik', 0, 1, 'C');
        $this->Ln(4);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(6);
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF_Mahasiswa('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(240, 240, 240);
$pdf->Cell(12, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'NIM', 1, 0, 'C', true);
$pdf->Cell(65, 8, 'Nama Mahasiswa', 1, 0, 'L', true);
$pdf->Cell(58, 8, 'Program Studi / Jurusan', 1, 0, 'L', true);
$pdf->Cell(25, 8, 'Angkatan', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$no = 1;
foreach ($mahasiswa as $row) {
    $pdf->Cell(12, 8, $no++, 1, 0, 'C');
    $pdf->Cell(30, 8, !empty($row['nim']) ? $row['nim'] : '-', 1, 0, 'C');
    $pdf->Cell(65, 8, $row['nama_lengkap'], 1, 0, 'L');
    $pdf->Cell(58, 8, !empty($row['jurusan']) ? $row['jurusan'] : '-', 1, 0, 'L');
    $pdf->Cell(25, 8, !empty($row['angkatan']) ? $row['angkatan'] : '-', 1, 1, 'C');
}

$pdf->Output('I', 'Laporan_Data_Mahasiswa_Magang.pdf');
?>