<?php
include_once "class/crudAlternatif.php";
include_once "class/crudPenilaian.php";
include_once "class/crudPeriode.php";
include_once "class/crudKriteria.php";
include_once "class/crudSubkriteria.php";

$crud=new crudPenilaian();
$_periode=new crudPeriode();
$_kriteria=new crudKriteria();
$_subkriteria=new crudSubkriteria();
$_alternatif=new crudAlternatif();

$periode=(int)@$_GET['periode'];
if($periode==0) {
	$periode=(int)@$_periode->getPeriodeTerbaru()['id_periode'];
}

// Simpan data jika tombol ditekan (PENILAIAN MASSAL)
if (@$_POST['btn_simpan']) {
    $alternatif_ids = @$_POST['alternatif'];
    $kriteria_ids = @$_POST['kriteria'];
    $nilai_asli_data = @$_POST['nilai_asli'];
    $nilai_kategori_data = @$_POST['nilai'];
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($alternatif_ids as $alt_index => $id_alternatif) {
        foreach ($kriteria_ids as $krit_index => $id_kriteria) {
            
            $nilai_asli = $nilai_asli_data[$id_alternatif][$id_kriteria] ?? '';
            $nilai_kategori = $nilai_kategori_data[$id_alternatif][$id_kriteria] ?? '';
            
            if (empty($nilai_asli) || empty($nilai_kategori)) {
                continue;
            }
            
            $data = array($id_alternatif, $id_kriteria, $nilai_asli, $nilai_kategori);
            
            $existing_data = $crud->getPenilaianByAlternatifKriteria($id_alternatif, $id_kriteria);
            
            if (count($existing_data) > 0) {
                $result = $crud->updateNilaiDanAsli($id_alternatif, $id_kriteria, $nilai_asli, $nilai_kategori);
            } else {
                $result = $crud->inputPenilaian($data);
            }
            
            if ($result) {
                $success_count++;
            } else {
                $error_count++;
            }
        }
    }
    
    // SET SESSION MESSAGE YANG BENAR
    if ($error_count == 0 && $success_count > 0) {
        $_SESSION['con'] = 1; // Success
        $_SESSION['message'] = "Data penilaian berhasil disimpan ($success_count data)";
    } else if ($error_count > 0) {
        $_SESSION['con'] = 3; // Warning
        $_SESSION['message'] = "Data disimpan dengan $error_count error ($success_count berhasil)";
    } else {
        $_SESSION['con'] = 0; // Info
        $_SESSION['message'] = "Tidak ada data yang disimpan";
    }
    
    // REDIRECT KE HALAMAN YANG SAMA
    // echo "<script>document.location = '?mod=penilaian&periode=$periode';</script>";
	// ganti Dengan ini:
	header("Location: ?mod=penilaian&periode=$periode");
	echo "<meta http-equiv='refresh' content='0;url=?mod=penilaian&periode=$periode'>";
    exit;
}
?>

<div class="col-md-12">
	<div class="card card-primary">
	<div class="card-header">
		<h4 class="m-0">Daftar Penilaian</h4>
	</div>
	<div class="card-body table-responsive">
		<!-- ALERT NOTIFICATION - PINDAHKAN KE SINI -->
		<?php 
		if(isset($_SESSION['con']) && $_SESSION['con'] != "") { ?>
			<div class="alert <?php echo ($_SESSION['con'] == 1) ? 'alert-success' : (($_SESSION['con'] == 3) ? 'alert-warning' : 'alert-info'); ?> alert-dismissable">
				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				<i class="icon fa fa-<?php echo ($_SESSION['con'] == 1) ? 'check' : (($_SESSION['con'] == 3) ? 'warning' : 'info'); ?>"></i>
				<?php 
				echo @$_SESSION['message'] ?: "Operasi selesai."; 
				?>
			</div>
		<?php 
		unset($_SESSION['con']);
		unset($_SESSION['message']);
		} ?>
	<div class="card-body table-responsive">
		<table class="" width="100%" cellspacing="0" style="border-bottom: 1px dotted #E4E4E4; margin-bottom: 10px;">
		<tr>
			<td>   
			<form action="" method="get" id="frmCari">
				<input type="hidden" name="mod" value="penilaian" />        
				<div class="form-group row">
					<label class="col-lg-1 col-form-label"><b>Periode</b></label>
					<div class="col-lg-3">
						<div class="input-group mb-3">
							<select name="periode" class="form-control" data-error="" required>
							<?php
							$result = $_periode->getPeriode();
							foreach ($result as $key => $data) {
							?>
							<option value="<?= $data['id_periode']; ?>" <?php if($data['id_periode']==$periode) { echo "selected"; } ?>><?= $data['nama_periode']; ?></option>
							<?php } ?>
							</select>
							<div class="input-group-append">
							<button type="submit" class="btn btn-info" title="Tampilkan Data"><i class="fa fa-search"></i></button>
							</div>
						</div>
						
					</div>	
				</div>
				</form>       
			</td>
		</tr>
		</table>			  
		<?php
			$d_kriteria=$_kriteria->getKriteria();
			$jml_kriteria=count($d_kriteria);
		?>
		<form action="?mod=penilaian&periode=<?= $periode; ?>" method="post" enctype="multipart/form-data" id="frInput" name="frInput" data-toggle="validator">
			<table class="table table-striped" id="tabel_dataX" width="100%" cellpadding="4" cellspacing="0">
				<thead>
					<tr>
						<th width="5%" class="no_sort" rowspan="2">No</th>
						<th width="20%" rowspan="2">Nama Alternatif</th>
						<th colspan="<?= $jml_kriteria; ?>" style="text-align: center;">Nilai Kriteria</th>
					</tr>
					<tr>
						<?php foreach($d_kriteria as $key => $dkriteria) { ?>
						<th>
							<input type="hidden" name="kriteria[]" value="<?= $dkriteria['id_kriteria']; ?>">
							<?= $dkriteria['nama_kriteria']; ?>
						</th>
						<?php } ?>
					</tr>
				</thead>
				<tbody>
					<?php
					$no=0;
					$result = $_alternatif->getAlternatif($periode);
					foreach ($result as $key => $data) {
						$no++; ?>
						<tr>
							<td><?= $no; ?></td>
							<td>
								<input type="hidden" name="alternatif[]" value="<?= $data['id_alternatif']; ?>">
								<?= $data['alternatif']; ?>
							</td>
							<?php 
							foreach($d_kriteria as $key => $dkriteria) { 
								$n=$crud->getPenilaianNilai($data['id_alternatif'], $dkriteria['id_kriteria']);
								$subkriteria=$_subkriteria->getSubkriteriaByIdKriteria($dkriteria['id_kriteria']);
							?>
							<td>
								<div class="col-md-12">
									<input type="text" name="nilai_asli[<?= $data['id_alternatif'] ?>][<?= $dkriteria['id_kriteria']; ?>]" value="<?= $n[0]['nilai_asli'] ?? '-'?>" readonly class="form-control form-control-sm">
								</div>
								<div class="col-md-12">
									<select name="nilai[<?= $data['id_alternatif']; ?>][<?= $dkriteria['id_kriteria']; ?>]" class="form-control form-control-sm">
										<option value="" selected disabled>-- Pilih --</option>
										<?php foreach($subkriteria as $sub) : ?>
											<option value="<?= $sub['nilai'] ?>" <?= (($n[0]['nilai'] ?? '-') == $sub['nilai']) ? 'selected' : '' ?>><?= $sub['nama_subkriteria'] ?></option>
										<?php endforeach ?>
									</select>
								</div>
							</td>
							<?php } ?>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			<div style="clear: both; height: 20px;"></div>
			<input type=submit value="Simpan Penilaian" name="btn_simpan" id='btn_simpan' class='btn btn-primary'>					
		</form>
			
	</div><!-- /.card-body -->
	</div><!-- /.card -->
</div><!-- /.col -->

<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Hapus Data?</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('frInput').addEventListener('submit', function(e) {
        let allFilled = true;
        const inputs = document.querySelectorAll('input[name^="nilai_asli["]');
        const selects = document.querySelectorAll('select[name^="nilai["]');
        
        // Check semua input nilai_asli
        inputs.forEach(input => {
            if (!input.value) {
                allFilled = false;
                input.style.borderColor = 'red';
            } else {
                input.style.borderColor = '';
            }
        });
        
        // Check semua select nilai
        selects.forEach(select => {
            if (!select.value) {
                allFilled = false;
                select.style.borderColor = 'red';
            } else {
                select.style.borderColor = '';
            }
        });
        
        if (!allFilled) {
            e.preventDefault();
            alert('Harap isi semua nilai asli dan pilih semua kategori sebelum menyimpan!');
        }
    });
});
</script>