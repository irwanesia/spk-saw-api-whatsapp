<?php
include_once "class/crudAlternatif.php";
include_once "class/crudPeriode.php";
include_once "class/crudKriteria.php";
include_once "class/crudPenilaian.php";
$_alternatif = new crudAlternatif();
$_periode = new crudPeriode();
$_kriteria = new crudKriteria();
$_penilaian = new crudPenilaian();

$stat = @$_GET['stat'];
$id = (int)$_alternatif->escapeString(@$_REQUEST['id']);
$periode = (int)$_alternatif->escapeString(@$_REQUEST['periode']);
$nik = ""; 
$alternatif = ""; 
$no_whatsapp = ""; 
$alamat = ""; 
$nilai_asli = array();
$data = array();

if ($stat == "ubah") {
    $result = $_alternatif->getAlternatifById($id);
    foreach ($result as $key => $data) {    
        $periode = $data['id_periode'];
        $nik = $data['nik'];
        $alternatif = $data['alternatif'];
        $no_whatsapp = $data['no_whatsapp'];
        $alamat = $data['alamat'];
    }
    
    // Ambil data penilaian yang sudah ada untuk alternatif ini
    $penilaian_result = $_penilaian->getPenilaianByAlternatif($id);
    foreach ($penilaian_result as $penilaian) {
        $nilai_asli[$penilaian['id_kriteria']] = $penilaian['nilai_asli'];
    }
}

if (@$_POST['btn_simpan']) {
    $id = $_alternatif->escapeString(@$_REQUEST['id']);
    $data[0] = $_alternatif->escapeString(@$_POST['periode']);
    $data[1] = $_alternatif->escapeString(@$_POST['nik']);
    $data[2] = $_alternatif->escapeString(@$_POST['alternatif']);
    $data[3] = $_alternatif->escapeString(@$_POST['no_whatsapp']);
    $data[4] = $_alternatif->escapeString(@$_POST['alamat']);
    $nilai_asli = @$_POST['nilai_asli']; // Mendapatkan nilai kriteria
    
    // Debug: Cek data yang diterima
    // var_dump($nilai_asli); die();
    
    if ($stat == "tambah") {
        $cek = $_alternatif->cekAlternatif(" nik='" . $data[1] . "' AND id_periode='" . $data[0] . "'");
        if (count($cek) == 0) {
            // Insert ke tabel alternatif
            $result = $_alternatif->inputAlternatif($data, "tambah", 0);
            
            if ($result) {
                // Ambil ID alternatif yang baru saja dimasukkan (yang terakhir)
                $last_alternatif = $_alternatif->getLastIDAlternatif();
                
                if (count($last_alternatif) > 0) {
                    $id_alternatif = $last_alternatif[0]['id_alternatif'];
                    
                    // Debug: Cek ID alternatif
                    // var_dump($id_alternatif); die();
                    
                    // Insert nilai kriteria ke tabel penilaian
                    $kriteria = $_kriteria->getKriteria();
                    foreach ($kriteria as $k) {
                        $id_kriteria = $k['id_kriteria'];
                        $nilai = isset($nilai_asli[$id_kriteria]) ? $_alternatif->escapeString($nilai_asli[$id_kriteria]) : '';
                        
                        $data_penilaian = array(
                            $id_alternatif,
                            $id_kriteria,
                            $nilai,
                            null // nilai (boleh null sementara)
                        );
                        
                        $_penilaian->inputPenilaian($data_penilaian);
                    }
                    
                    $_SESSION['con'] = 1;
                    echo "<script language='JavaScript'>document.location='?mod=alternatif&periode=" . $data[0] . "'</script>";
                } else {
                    echo "<script language='JavaScript'>alert('Gagal mendapatkan ID alternatif yang baru.'); window.history.back();</script>";
                }
            } else {
                echo "<script language='JavaScript'>alert('Gagal menyimpan data alternatif.'); window.history.back();</script>";
            }
        } else {
            echo "<script language='JavaScript'>alert('NIK calon penerima bansos sudah terdaftar.'); window.history.back();</script>";
        }
    } elseif ($stat == "ubah") {
        $cek = $_alternatif->cekAlternatif(" nik='" . $data[1] . "' AND id_periode='" . $data[0] . "' AND id_alternatif<>$id");
        if (count($cek) == 0) {
            // Update tabel alternatif
            $result = $_alternatif->inputAlternatif($data, "ubah", $id);
            
            if ($result) {
                // Update nilai kriteria di tabel penilaian
                $kriteria = $_kriteria->getKriteria();
                foreach ($kriteria as $k) {
                    $id_kriteria = $k['id_kriteria'];
                    $nilai = isset($nilai_asli[$id_kriteria]) ? $_alternatif->escapeString($nilai_asli[$id_kriteria]) : '';
                    
                    // Cek apakah data penilaian sudah ada
                    $cek_penilaian = $_penilaian->getPenilaianByAlternatifKriteria($id, $id_kriteria);
                    
                    if (count($cek_penilaian) > 0) {
                        // Update data penilaian yang sudah ada
                        $data_penilaian = array(
                            $id,
                            $id_kriteria,
                            $nilai,
                            null // nilai (boleh null sementara)
                        );
                        
                        $_penilaian->updatePenilaian($data_penilaian, $cek_penilaian[0]['id_penilaian']);
                    } else {
                        // Insert data penilaian baru
                        $data_penilaian = array(
                            $id,
                            $id_kriteria,
                            $nilai,
                            null // nilai (boleh null sementara)
                        );
                        
                        $_penilaian->inputPenilaian($data_penilaian);
                    }
                }
                
                $_SESSION['con'] = 2;
                echo "<script language='JavaScript'>document.location='?mod=alternatif&periode=" . $data[0] . "'</script>";
            } else {
                echo "<script language='JavaScript'>alert('Gagal mengupdate data alternatif.'); window.history.back();</script>";
            }
        } else {
            echo "<script language='JavaScript'>alert('NIK calon penerima bansos sudah terdaftar.'); window.history.back();</script>";
        }
    }
} elseif ($stat == "hapus" && $id != "") {
    // Hapus data penilaian terlebih dahulu (foreign key constraint)
    $result_penilaian = $_penilaian->deleteByAlternatif($id);
    
    // Kemudian hapus data alternatif
    $result = $_alternatif->delete($id, 'id_alternatif', 'saw_alternatif');
    
    if ($result) {
        echo "<script language='JavaScript'>document.location='?mod=alternatif&periode=" . $periode . "'</script>";
        $_SESSION['con'] = 3;
    }
}
?>

<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h4 class="m-0"><?php if($stat=="ubah") { echo "Ubah"; } else { echo "Tambah"; } ?> Calon bansos</h4>
        </div>
        <div class="card-body">
            <form action="?mod=alternatif-input&stat=<?php echo $stat; ?>" method="post" enctype="multipart/form-data" id="frInput" name="frInput" class="needs-validation" novalidate>
                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                
                <!-- Periode -->
                <div class="row mb-3">
                    <div class="col-md-6">
                            <?php
                                $result = $_GET['periode'];
                                $data = $_periode->getPeriodeById($result);
                            ?>
                        <div class="form-group">
                            <h4>Periode <?= $data[0]['nama_periode'] ?></h4>
                            <input type="hidden" name="periode" id="periode" class="form-control" value="<?= $data[0]['id_periode'] ?>" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                        <!-- nik Calon Bansos -->
                        <div class="form-group mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" name="nik" id="nik" class="form-control" value="<?php echo $nik; ?>" required>
                            <div class="invalid-feedback">NIK harus diisi.</div>
                        </div>
            
                        <!-- Nama Calon Bansos -->
                        <div class="form-group mb-3">
                            <label for="alternatif" class="form-label">Nama Calon Bansos</label>
                            <input type="text" name="alternatif" id="alternatif" class="form-control" value="<?php echo $alternatif; ?>" required>
                            <div class="invalid-feedback">Nama harus diisi.</div>
                        </div>
            
                        <!-- No WhatsApp -->
                        <div class="form-group mb-3">
                            <label for="no_whatsapp" class="form-label">No WhatsApp</label>
                            <input type="text" name="no_whatsapp" id="no_whatsapp" class="form-control" value="<?php echo $no_whatsapp; ?>" required>
                            <div class="invalid-feedback">Nomor WhatsApp harus diisi.</div>
                        </div>
            
                        <!-- Alamat -->
                        <div class="form-group mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3" required><?php echo $alamat; ?></textarea>
                            <div class="invalid-feedback">Alamat harus diisi.</div>
                        </div>
                    </div>
                    
                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <?php 
                        $kriteria = $_kriteria->getKriteria();
                        foreach($kriteria as $k) : 
                            // Tentukan nilai default
                            $nilai_default = ""; // Nilai default untuk mode tambah
                            
                            // Jika mode ubah dan ada nilai yang sudah disimpan, gunakan nilai tersebut
                            if ($stat == "ubah" && isset($nilai_asli[$k['id_kriteria']])) {
                                $nilai_default = $nilai_asli[$k['id_kriteria']];
                            }
                        ?>
                            <!-- Kriteria -->
                            <div class="form-group mb-3">
                                <label for="kriteria_<?= $k['id_kriteria'] ?>" class="form-label">
                                    <?= $k['nama_kriteria'] ?>
                                </label>
                                <?php if($k['nama_kriteria'] == 'Kondisi Rumah') : ?>
                                    <select name="nilai_asli[<?= $k['id_kriteria'] ?>]" 
                                        id="kriteria_<?= $k['id_kriteria'] ?>" 
                                        class="form-control"
                                        required>
                                        <option value="">- Pilih -</option>
                                        <option value="Sangat Tidak Layak" <?= ($nilai_default == 'Sangat Tidak Layak') ? 'selected' : '' ?>>Sangat Tidak Layak</option>
                                        <option value="Tidak Layak" <?= ($nilai_default == 'Tidak Layak') ? 'selected' : '' ?>>Tidak Layak</option>
                                        <option value="Cukup Layak" <?= ($nilai_default == 'Cukup Layak') ? 'selected' : '' ?>>Cukup Layak</option>
                                        <option value="Layak" <?= ($nilai_default == 'Layak') ? 'selected' : '' ?>>Layak</option>
                                        <option value="Sangat Layak" <?= ($nilai_default == 'Sangat Layak') ? 'selected' : '' ?>>Sangat Layak</option>
                                    </select>
                                    <div class="invalid-feedback">Nilai untuk <?= $k['nama_kriteria'] ?> harus diisi.</div>
                                <?php else : ?>
                                    <input type="text" 
                                        name="nilai_asli[<?= $k['id_kriteria'] ?>]" 
                                        id="kriteria_<?= $k['id_kriteria'] ?>" 
                                        value="<?= htmlspecialchars($nilai_default) ?>" 
                                        class="form-control"
                                        required>
                                    <div class="invalid-feedback">Nilai untuk <?= $k['nama_kriteria'] ?> harus diisi.</div>
                                <?php endif ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="d-flex gap-2">
                            <input type="submit" value="Simpan Data" name="btn_simpan" id="btn_simpan" class="btn btn-primary">
                            <input type="button" value="Selesai" id="btn_batal" class="btn btn-danger" onclick="document.location='./?mod=alternatif&periode=<?php echo $periode; ?>'">
                        </div>
                    </div>
                </div>        
            </form>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
</div><!-- /.col -->

<script>
	// Example starter JavaScript for disabling form submissions if there are invalid fields
	(function() {
		'use strict';
		window.addEventListener('load', function() {
			// Fetch all the forms we want to apply custom Bootstrap validation styles to
			var forms = document.getElementsByClassName('needs-validation');
			// Loop over them and prevent submission
			var validation = Array.prototype.filter.call(forms, function(form) {
				form.addEventListener('submit', function(event) {
					if (form.checkValidity() === false) {
						event.preventDefault();
						event.stopPropagation();
					}
					form.classList.add('was-validated');
				}, false);
			});
		}, false);
	})();
</script>