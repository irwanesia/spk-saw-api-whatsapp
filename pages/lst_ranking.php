<?php
include_once "class/crudPeriode.php";
include_once "class/crudHasil.php";

$_hasil = new crudHasil();
$_periode = new crudPeriode();

// Ambil parameter periode dari URL
$periode = (int)@$_GET['periode'];

// Jika tidak ada periode yang dipilih, ambil periode terbaru
if($periode == 0) {
    $periode_terbaru = $_periode->getPeriodeTerbaru();
    $periode = $periode_terbaru ? (int)$periode_terbaru['id_periode'] : 0;
}

// Ambil data ranking berdasarkan periode
$hasil_ranking = array();
$nama_periode = "";
if($periode > 0) {
    $hasil_ranking = $_hasil->getRankingByPeriode($periode);
    
    // Ambil nama periode
    $result_periode = $_periode->getPeriode();
    foreach ($result_periode as $data) {
        if($data['id_periode'] == $periode) {
            $nama_periode = $data['nama_periode'];
            break;
        }
    }
}

// Informasi desa (bisa disimpan di database atau config)
$nama_desa = "DESA SAKALA";
$alamat_desa = "Jl. Raya Sakala No. 123, Kec. Sapeken, Kab. Sumenep";
$nama_kepala_desa = "Buhari muslim M. S.pd";
$nip_kepala_desa = "19651231 xxxxxx 1 012";

?>
<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header d-flex justify-content-between">
            <h4 class="m-0">Laporan</h4>
            <?php if($periode > 0 && !empty($hasil_ranking)): ?>
            <div class="card-tools">
                <button type="button" class="btn btn-success btn-sm" onclick="cetakLaporan()">
                    <i class="fa fa-print"></i> Cetak Laporan
                </button>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="card-body table-responsive">
            <table class="" width="100%" cellspacing="0" style="border-bottom: 1px dotted #E4E4E4; margin-bottom: 10px;">
                <tr>
                    <td>   
                    <form action="" method="get" id="frmCari">
                    <input type="hidden" name="mod" value="laporan" />
                    <div class="form-group row">
                        <label class="col-lg-1 col-form-label"><b>Periode</b></label>
                        <div class="col-lg-3">
                            <div class="input-group mb-3">
                                <select name="periode" class="form-control" required onchange="this.form.submit()">
									<option value="" selected disabled>- Pilih Periode -</option>
									<?php
									$result = $_periode->getPeriode();
									foreach ($result as $key => $data) {
										$selected = ($data['id_periode'] == $periode) ? "selected" : "";
										echo "<option value='{$data['id_periode']}' $selected>{$data['nama_periode']}</option>";
									}
									?>
                                </select>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-info" title="Tampilkan Data">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>	
                    </div>
                    </form>       
                    </td>
                </tr>
            </table>	
        </div>

        <?php if($periode > 0 && !empty($hasil_ranking)): ?>
        <div class="card-body table-responsive">
            <h6 class="text-primary">Hasil Ranking Penerima Bansos - <?= $nama_periode; ?></h6>
            <table class="table table-striped" id="tabel_data_simple1" width="100%" cellpadding="4" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">Ranking</th>
                        <th width="12%">NIK</th>
                        <th width="20%">Calon Penerima Bansos</th>
                        <th width="30%">Alamat</th>
                        <th width="10%">Nilai V</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasil_ranking as $rank): ?>
                        <tr>
                            <td><strong><?= $rank['ranking']; ?></strong></td>
                            <td><?= $rank['nik']; ?></td>
                            <td><?= $rank['alternatif']; ?></td>
                            <td><?= $rank['alamat']; ?></td>
                            <td><strong class="text-success"><?= number_format($rank['nilai_V'], 4); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php elseif($periode > 0): ?>
        <div class="card-body">
            <div class="alert alert-warning">
                <i class="fa fa-info-circle"></i> Tidak ada data ranking untuk periode yang dipilih.
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Preview Cetak -->
<div class="modal fade" id="modalCetak" tabindex="-1" role="dialog" aria-labelledby="modalCetakLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCetakLabel">Preview Cetak Laporan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="printableArea">
                    <!-- Kop Surat -->
                    <table width="100%" border="0" cellpadding="5" cellspacing="0">
                        <tr>
                            <td width="80" align="center" valign="top">
                                <img src="assets/images/logo-desa.png" width="70" height="70" style="border: 1px solid #ddd;">
                            </td>
                            <td align="center" valign="top">
                                <font size="4" style="font-weight: bold;">PEMERINTAH <?= strtoupper($nama_desa); ?></font><br>
                                <font size="3" style="font-weight: bold;">KECAMATAN SAPEKEN</font><br>
                                <font size="2"><?= $alamat_desa; ?></font><br>
                                <font size="2">Email: desasakala@email.com | Telp: (021) 123456</font>
                            </td>
                        </tr>
                    </table>
                    <hr style="border: 2px solid #000; margin: 10px 0;">
                    
                    <!-- Judul Laporan -->
                    <h4 align="center" style="margin: 20px 0;">
                        LAPORAN HASIL SELEKSI PENERIMA BANTUAN SOSIAL<br>
                        PERIODE <?= strtoupper($nama_periode); ?>
                    </h4>
                    
                    <!-- Tanggal -->
                    <table width="100%">
                        <tr>
                            <td width="70%"></td>
                            <td align="left">
                                <?= ucwords(strtolower($nama_desa)); ?>, <?= date('d F Y'); ?>
                            </td>
                        </tr>
                    </table>
                    
                    <!-- Data Penerima -->
                    <table width="100%" border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; margin: 15px 0;">
                        <thead>
                            <tr style="background-color: #f5f5f5;">
                                <th width="5%" align="center">Ranking</th>
                                <th width="12%" align="center">NIK</th>
                                <th width="23%" align="center">Nama Calon Penerima</th>
                                <th width="35%" align="center">Alamat</th>
                                <th width="10%" align="center">Nilai Akhir</th>
                                <th width="15%" align="center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            foreach ($hasil_ranking as $rank): 
                                $keterangan = $counter <= 10 ? "DITERIMA" : "CADANGAN";
                            ?>
                                <tr>
                                    <td align="center"><?= $rank['ranking']; ?></td>
                                    <td align="center"><?= $rank['nik']; ?></td>
                                    <td><?= $rank['alternatif']; ?></td>
                                    <td><?= $rank['alamat']; ?></td>
                                    <td align="center"><?= number_format($rank['nilai_V'], 4); ?></td>
                                    <td align="center"><?= $keterangan; ?></td>
                                </tr>
                            <?php 
                                $counter++;
                            endforeach; 
                            ?>
                        </tbody>
                    </table>
                    
                    <!-- Keterangan -->
                    <div style="margin: 10px 0; font-size: 12px;">
                        <strong>Keterangan:</strong><br>
                        - DITERIMA: 10 peringkat teratas yang akan menerima bantuan<br>
                        - CADANGAN: Peringkat berikutnya sebagai calon pengganti jika ada yang mengundurkan diri
                    </div>
                    
                    <!-- Tanda Tangan -->
                    <table width="100%" style="margin-top: 50px;">
                        <tr>
                            <td width="70%"></td>
                            <td align="center">
                                <strong>KEPALA <?= strtoupper($nama_desa); ?></strong><br><br><br><br>
                                <u><strong><?= $nama_kepala_desa; ?></strong></u><br>
                                NIP. <?= $nip_kepala_desa; ?>
                            </td>
                        </tr>
                    </table>
                    
                    <!-- Footer -->
                    <div style="margin-top: 30px; font-size: 10px; text-align: center; border-top: 1px solid #ddd; padding-top: 5px;">
                        Laporan ini dicetak secara otomatis dari Sistem Pendukung Keputusan Penerima Bansos <?= $nama_desa; ?> 
                        pada tanggal <?= date('d/m/Y H:i:s'); ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printDiv('printableArea')">
                    <i class="fa fa-print"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Auto submit ketika select periode berubah
document.querySelector('select[name="periode"]').addEventListener('change', function() {
    document.getElementById('frmCari').submit();
});

// DataTable initialization
$(document).ready(function() {
    $('#tabel_data_simple1').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "order": [[0, 'asc']]
    });
});

// Fungsi untuk menampilkan modal cetak
function cetakLaporan() {
    $('#modalCetak').modal('show');
}

// Fungsi untuk mencetak div tertentu
function printDiv(divName) {
    var printContents = document.getElementById(divName).innerHTML;
    var originalContents = document.body.innerHTML;
    
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}

// CSS untuk cetakan
var style = document.createElement('style');
style.innerHTML = `
    @media print {
        body * {
            visibility: hidden;
        }
        #printableArea, #printableArea * {
            visibility: visible;
        }
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            font-size: 12px;
        }
        .modal-footer, .modal-header {
            display: none !important;
        }
        .modal-dialog {
            max-width: 100% !important;
            margin: 0 !important;
        }
        .modal-content {
            border: none !important;
            box-shadow: none !important;
        }
    }
`;
document.head.appendChild(style);
</script>