<?php
include_once "class/mSAW.php";
include_once "class/crudPeriode.php";
include_once "class/crudKriteria.php";
include_once "class/crudAlternatif.php";
include_once "class/crudNilai.php";
include_once "class/crudHasil.php";
include_once "config/database.php";

$_periode = new crudPeriode();
$_kriteria = new crudKriteria();
$_alternatif = new crudAlternatif();
$_nilai = new crudNilai();
$_saw = new mSAW();
$_hasil = new crudHasil();

$periode = $_GET['id'] ?? null;
if (!$periode) {
    echo "ID Periode tidak ditemukan.";
    exit;
}

$data_kriteria = $_kriteria->getKriteriaByPeriode($periode);
$data_alternatif = $_alternatif->getAlternatifByPeriode($periode);
$data_nilai = $_nilai->getNilaiByPeriode($periode);

$nilai_array = [];
foreach ($data_nilai as $nilai) {
    $nilai_array[$nilai['id_alternatif']][$nilai['id_kriteria']] = $nilai['nilai'];
}

if (count($data_kriteria) > 0 && count($data_alternatif) > 0) {
    $hasil = $_saw->SAW($data_kriteria, $data_alternatif, $nilai_array);

    // Hapus hasil lama
    mysqli_query($db->conn, "DELETE FROM saw_hasil WHERE id_periode = '$periode'");

    // Simpan hasil baru ke saw_hasil
    $nilai_v = $hasil['nilai_V'];
    arsort($nilai_v); // Urutkan dari tertinggi ke terendah

    $rank = 1;
    foreach ($nilai_v as $id_alternatif => $nilai) {
        $status = ($rank <= 10) ? 'DITERIMA' : 'TIDAK DITERIMA';
        $query = "INSERT INTO saw_hasil (id_periode, id_alternatif, nilai, status, created_at)
                  VALUES ('$periode', '$id_alternatif', '$nilai', '$status', NOW())";
        mysqli_query($db->conn, $query);
        $rank++;
    }
    
    echo "<script>alert('Perhitungan dan penyimpanan hasil berhasil.');</script>";
} else {
    echo "<script>alert('Data tidak lengkap untuk dilakukan perhitungan.');</script>";
}
?>
