<?php
include_once "class/crudPeriode.php";
include_once "class/crudHasil.php";
include_once "class/crudBroadcast.php";

$_periode = new crudPeriode();
$_hasil = new crudHasil();
$_broadcast = new crudBroadcast();

$periode = (int)@$_GET['periode'];
if($periode == 0) {
    $periode_terbaru = $_periode->getPeriodeTerbaru();
    $periode = $periode_terbaru ? (int)$periode_terbaru['id_periode'] : 0;
}

// Handle form submission
if(isset($_POST['btn_broadcast'])) {
    $id_periode = (int)$_POST['periode'];
    $pesan_diterima = trim($_POST['pesan_diterima']);
    $pesan_tidak_diterima = trim($_POST['pesan_tidak_diterima']);
    
    if(!empty($pesan_diterima) && !empty($pesan_tidak_diterima)) {
        $result = $_broadcast->kirimBroadcast($id_periode, $pesan_diterima, $pesan_tidak_diterima);
        
        if($result['success']) {
            echo "<div class='alert alert-success'>";
            echo "<h5><i class='fas fa-check-circle'></i> Broadcast Berhasil Dikirim!</h5>";
            echo "<p>Berhasil dikirim ke: " . $result['success_count'] . " penerima</p>";
            
            // Tampilkan log jika perlu
            if(!empty($result['log'])) {
                echo "<details><summary>Lihat Detail Log</summary>";
                echo "<pre>" . implode("\n", $result['log']) . "</pre>";
                echo "</details>";
            }
            echo "</div>";
        } else {
            echo "<div class='alert alert-danger'>";
            echo "<h5><i class='fas fa-times-circle'></i> Gagal Mengirim Broadcast!</h5>";
            echo "<p>Error: " . json_encode($result['response']) . "</p>";
            
            if(!empty($result['log'])) {
                echo "<details><summary>Lihat Detail Log</summary>";
                echo "<pre>" . implode("\n", $result['log']) . "</pre>";
                echo "</details>";
            }
            echo "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>";
        echo "<i class='fas fa-exclamation-triangle'></i> Pesan tidak boleh kosong!";
        echo "</div>";
    }
}

// Get hasil ranking untuk preview
$hasil_ranking = array();
if($periode > 0) {
    $hasil_ranking = $_hasil->getRankingByPeriode($periode);
}
?>

<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h4 class="m-0"><i class="fas fa-broadcast-tower"></i> Broadcast WhatsApp</h4>
        </div>
        
        <div class="card-body">
            <form action="" method="get" id="frmCari" class="mb-4">
                <input type="hidden" name="mod" value="broadcast_whatsapp" />
                <div class="form-group row">
                    <label class="col-lg-2 col-form-label"><b>Pilih Periode</b></label>
                    <div class="col-lg-4">
                        <select name="periode" class="form-control" required onchange="this.form.submit()">
                            <option value="">- Pilih Periode -</option>
                            <?php
                            $result_periode = $_periode->getPeriode();
                            foreach ($result_periode as $data) {
                                $selected = ($data['id_periode'] == $periode) ? "selected" : "";
                                echo "<option value='{$data['id_periode']}' $selected>{$data['nama_periode']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </form>

            <?php if($periode > 0): ?>
            <form action="" method="post" id="frmBroadcast">
                <input type="hidden" name="periode" value="<?= $periode ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-success">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-check-circle"></i> Pesan untuk yang DITERIMA</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <textarea name="pesan_diterima" class="form-control" rows="6" placeholder="Tulis pesan untuk penerima yang DITERIMA..." required><?= isset($_POST['pesan_diterima']) ? $_POST['pesan_diterima'] : 'Selamat! Anda diterima sebagai penerima bansos periode ini. Terima kasih.' ?></textarea>
                                </div>
                                <small class="text-muted">Gunakan placeholder: {nama}, {nik}, {ranking}, {nilai}</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card card-danger">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-times-circle"></i> Pesan untuk yang TIDAK DITERIMA</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <textarea name="pesan_tidak_diterima" class="form-control" rows="6" placeholder="Tulis pesan untuk penerima yang TIDAK DITERIMA..." required><?= isset($_POST['pesan_tidak_diterima']) ? $_POST['pesan_tidak_diterima'] : 'Maaf, Anda tidak diterima sebagai penerima bansos periode ini. Terima kasih.' ?></textarea>
                                </div>
                                <small class="text-muted">Gunakan placeholder: {nama}, {nik}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-users"></i> Preview Penerima</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>No WhatsApp</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $diterima = 0;
                                            $tidak_diterima = 0;
                                            foreach ($hasil_ranking as $rank): 
                                                if($rank['ranking'] <= 10) { // Contoh: 10 penerima teratas
                                                    $diterima++;
                                                    $status = '<span class="badge badge-success">DITERIMA</span>';
                                                } else {
                                                    $tidak_diterima++;
                                                    $status = '<span class="badge badge-danger">TIDAK DITERIMA</span>';
                                                }
                                            ?>
                                                <tr>
                                                    <td><?= $status ?></td>
                                                    <td><?= $rank['nik'] ?></td>
                                                    <td><?= $rank['alternatif'] ?></td>
                                                    <td><?= $rank['no_whatsapp'] ?? 'Tidak ada' ?></td>
                                                    <td><?= $rank['ranking'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="5" class="text-center">
                                                    <strong>Total: <?= count($hasil_ranking) ?> orang</strong> | 
                                                    Diterima: <?= $diterima ?> | 
                                                    Tidak Diterima: <?= $tidak_diterima ?>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12 text-center">
                        <button type="submit" name="btn_broadcast" class="btn btn-primary btn-lg" onclick="return confirm('Apakah Anda yakin ingin mengirim broadcast ke semua penerima?')">
                            <i class="fas fa-paper-plane"></i> Kirim Broadcast
                        </button>
                    </div>
                </div>
            </form>
            <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Silakan pilih periode terlebih dahulu.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Auto format placeholder
document.querySelectorAll('textarea').forEach(textarea => {
    textarea.addEventListener('focus', function() {
        this.style.height = '150px';
    });
    
    textarea.addEventListener('blur', function() {
        this.style.height = '100px';
    });
});
</script>