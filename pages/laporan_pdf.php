<?php
require_once "../vendor/dompdf/autoload.inc.php";
use Dompdf\Dompdf;

$conn = new mysqli("localhost", "root", "", "sakalabansos");
$periode = isset($_GET['periode']) ? (int)$_GET['periode'] : 0;

$sql = "SELECT sh.*, sa.kode, sa.alternatif 
        FROM saw_hasil sh 
        JOIN saw_alternatif sa ON sh.id_alternatif = sa.id_alternatif 
        WHERE sh.id_periode = $periode 
        ORDER BY sh.nilai DESC";
$res = $conn->query($sql);

$html = "<h3 style='text-align:center;'>Laporan Hasil Seleksi Penerima Bansos Desa Sakala</h3>";
$html .= "<table border='1' cellpadding='5' cellspacing='0' width='100%'>
<tr><th>No</th><th>Kode</th><th>Nama</th><th>Nilai</th><th>Status</th></tr>";
$no = 1;
while ($row = $res->fetch_assoc()) {
    $warna = ($row['status'] == 'DITERIMA') ? '#d4edda' : '#f8d7da';
    $html .= "<tr style='background:$warna'>
        <td>{$no}</td>
        <td>{$row['kode']}</td>
        <td>{$row['alternatif']}</td>
        <td>" . number_format($row['nilai'], 4) . "</td>
        <td><b>{$row['status']}</b></td>
    </tr>";
    $no++;
}
$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();
$dompdf->stream("laporan_seleksi_bansos.pdf", ["Attachment" => false]);
exit;
