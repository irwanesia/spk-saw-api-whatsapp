<?php
include_once "class/crudPeriode.php";
$_periode = new crudPeriode();
$conn = new mysqli("localhost", "root", "", "sakalabansos");

$periode = isset($_GET['periode']) ? (int)$_GET['periode'] : 0;
if ($periode == 0) {
    $get = $_periode->getPeriodeTerbaru();
    $periode = isset($get['id_periode']) ? $get['id_periode'] : 0;
}

// Ambil data hasil SAW dari saw_hasil
$sql = "SELECT sh.*, sa.kode, sa.alternatif 
        FROM saw_hasil sh 
        JOIN saw_alternatif sa ON sh.id_alternatif = sa.id_alternatif 
        WHERE sh.id_periode = $periode 
        ORDER BY sh.nilai DESC";
$res = $conn->query($sql);
$data_terima = [];
$data_tolak = [];
while ($row = $res->fetch_assoc()) {
    if ($row['status'] == "DITERIMA") {
        $data_terima[] = $row;
    } else {
        $data_tolak[] = $row;
    }
}
?>

<div class="card">
    <div class="card-header"><h5>Laporan Hasil Seleksi Penerima Bansos Desa Sakala</h5></div>
    <div class="card-body">
        <form method="get">
            <input type="hidden" name="mod" value="laporan">
            <div class="form-group row">
                <label class="col-sm-2">Pilih Periode</label>
                <div class="col-sm-4">
                    <select name="periode" class="form-control" required>
                        <?php
                        $list = $_periode->getPeriode();
                        foreach ($list as $d) {
                            $sel = ($d['id_periode'] == $periode) ? "selected" : "";
                            echo "<option value='{$d['id_periode']}' $sel>{$d['nama_periode']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <button class="btn btn-info" type="submit">Tampilkan</button>
                </div>
                <div class="col-sm-4 text-right">
                    <a href="pages/laporan_pdf.php?periode=<?php echo $periode; ?>" class="btn btn-danger" target="_blank"><i class="fa fa-print"></i> Cetak PDF</a>
                </div>
            </div>
        </form>

        <h6 class="mt-4 text-success">✅ DITERIMA</h6>
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Kode</th><th>Nama</th><th>Nilai</th><th>Status</th></tr></thead>
            <tbody>
                <?php $no=1; foreach ($data_terima as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['kode'] ?></td>
                    <td><?= $row['alternatif'] ?></td>
                    <td><?= number_format($row['nilai'], 4) ?></td>
                    <td class="text-success"><b><?= $row['status'] ?></b></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h6 class="mt-4 text-danger">❌ TIDAK DITERIMA</h6>
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Kode</th><th>Nama</th><th>Nilai</th><th>Status</th></tr></thead>
            <tbody>
                <?php $no=1; foreach ($data_tolak as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['kode'] ?></td>
                    <td><?= $row['alternatif'] ?></td>
                    <td><?= number_format($row['nilai'], 4) ?></td>
                    <td class="text-danger"><b><?= $row['status'] ?></b></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
