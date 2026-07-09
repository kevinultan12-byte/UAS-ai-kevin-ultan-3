<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { die("Akses ditolak."); }

require_once 'config/koneksi.php';
require_once 'includes/fungsi_saw.php';
require_once 'library/fpdf/fpdf.php';

$data = hitung_saw($pdo);

class PDF_Laporan extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 7, 'SISTEM PENDUKUNG KEPUTUSAN (SPK) PEMILIHAN TEMPAT MAGANG', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Laporan Hasil Analisis Rekomendasi Akhir Perankingan Perusahaan', 0, 1, 'C');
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

$pdf = new PDF_Laporan('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(240, 240, 240);
$pdf->Cell(15, 8, 'Rank', 1, 0, 'C', true);
$pdf->Cell(85, 8, 'Nama Perusahaan', 1, 0, 'L', true);
$pdf->Cell(55, 8, 'Bidang Usaha', 1, 0, 'L', true);
$pdf->Cell(35, 8, 'Nilai Akhir (V)', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$no = 1;
foreach ($data as $row) {
    $pdf->Cell(15, 8, $no++, 1, 0, 'C');
    $pdf->Cell(85, 8, $row['nama_perusahaan'], 1, 0, 'L');
    $pdf->Cell(55, 8, $row['bidang_usaha'], 1, 0, 'L');
    $pdf->Cell(35, 8, $row['nilai_akhir'], 1, 1, 'C');
}

$pdf->Output('I', 'Laporan_Rekomendasi_Magang.pdf');
?>