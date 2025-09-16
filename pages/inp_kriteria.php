<?php
include_once "class/crudKriteria.php";
$crud=new crudKriteria();

$stat	= @$_GET['stat'];
$id		= (int)$crud->escapeString(@$_REQUEST['id']);
$pesan	= 0;

$data=array();
$kode=""; $nama_kriteria=""; $nilai_atribut=""; $bobot=0;

if($stat=="ubah") {
	$result = $crud->getKriteriaById($id);
	foreach ($result as $key => $data) {
		$kode=$data['kode'];	
		$nama_kriteria=$data['nama_kriteria'];
		$nilai_atribut=$data['nilai_atribut'];
		$bobot=$data['bobot'];
	}
}

if(@$_POST['btn_simpan']) {
	$id				= $crud->escapeString(@$_REQUEST['id']);
	$data[0]		= $crud->escapeString(@$_POST['kode']);
	$data[1]		= $crud->escapeString(@$_POST['nama_kriteria']);
	$data[2]		= $crud->escapeString(@$_POST['nilai_atribut']);
	$data[3]		= $crud->escapeString(@$_POST['bobot']);

	if($stat=="tambah") {
		$cek=$crud->cekKriteria(" kode='".$data[0]."' OR nama_kriteria='".$data[1]."'");
		if(count($cek)==0) {
			$result = $crud->inputKriteria($data, "tambah", 0);
			if($result==true) {
			?>
			<script language="JavaScript">document.location='?mod=kriteria'</script>
			<?php
			$_SESSION['con']=1;
			}
		} else {
			?>
			<script language="JavaScript">alert('Kode atau nama kriteria sudah terdaftar.'); window.history.back();</script>
			<?php
		}
	} elseif($stat=="ubah") {
		$cek=$crud->cekKriteria(" (kode='".$data[0]."' OR nama_kriteria='".$data[1]."') AND id_kriteria<>$id", 0);
		if(count($cek)==0) {
			$result = $crud->inputKriteria($data, "ubah", $id);
			if($result==true) {
			?>
			<script language="JavaScript">document.location='?mod=kriteria'</script>
			<?php
			$_SESSION['con']=2;
			}
		} else {
			?>
			<script language="JavaScript">alert('Kode atau nama kriteria sudah terdaftar.'); window.history.back();</script>
			<?php
		}
	}
} elseif($stat=="hapus" && $id!="") {
	$result = $crud->delete($id, 'id_kriteria', 'saw_kriteria');
	if($result) {
		?>
		<script language="JavaScript">document.location='?mod=kriteria'</script>
		<?php
		$_SESSION['con']=3;
	}
}
?>

<div class="col-md-12">
	<div class="card card-primary">

	<div class="card-header">
		<h4 class="m-0"><?php if($stat=="ubah") { echo "Ubah"; } else { echo "Tambah"; } ?> Kriteria</h4>
	</div>

	<form role="form" action="?mod=kriteria-input&stat=<?php echo $stat; ?>" method="post" enctype="multipart/form-data" id="frInput" name="frInput"  class="needs-validation" novalidate>
		<div class="card-body">
			<input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
			<div class="form-group row">
					<label class="col-lg-2 col-sm-12 col-form-label">Kode Kriteria</label>
					<div class="col-lg-3 col-sm-12">
						<input type="text" name="kode" class="form-control" value="<?php echo $kode; ?>" required>
						<div class="invalid-tooltip">Kode kriteria harus diisi.</div>
					</div>
			</div>
			<div class="form-group row">
					<label class="col-lg-2 col-sm-12 col-form-label">Nama Kriteria</label>
					<div class="col-lg-5 col-sm-12">
						<input type="text" name="nama_kriteria" class="form-control" value="<?php echo $nama_kriteria; ?>" required>
						<div class="invalid-tooltip">Nama kriteria harus diisi.</div>
					</div>
			</div>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Tipe</label>
				<div class="col-lg-3 col-sm-12">
					<select name="nilai_atribut" class="form-control" data-error="Pilih dahulu" required style="width:100%; padding:6px 5px;" required>
						<option value="">- Pilih -</option>
						<option value="Keuntungan" <?php if($nilai_atribut=="Keuntungan") { echo "selected"; } ?>>Keuntungan</option>
						<option value="Biaya" <?php if($nilai_atribut=="Biaya") { echo "selected"; } ?>>Biaya</option>
					</select>
					<div class="invalid-tooltip">Silahkan pilih</div>					
				</div>
			</div>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Bobot</label>
				<div class="col-lg-3 col-sm-12">
					<input type="number" name="bobot" min="1" max="99" step="1" class="form-control" value="<?php echo $bobot; ?>" required>
					<div class="invalid-tooltip">Harus diisi antara 1 - 99.</div>
				</div>
			</div>
			<div class="form-group row">	
				<label class="col-lg-2 col-sm-12 col-form-label">&nbsp;</label>
				<div class="col-lg-10 col-sm-12">
					<input type=submit value="Simpan Data" name="btn_simpan" id='btn_simpan' class='btn btn-primary'>
					<input type=button value=Selesai id='btn_batal' class='btn btn-danger' onclick="document.location='./?mod=kriteria'">
				</div>
			</div>
		</div>
		<!-- /.card-body -->
	</form>
	</div><!-- /.card -->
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