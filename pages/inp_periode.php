<?php
include_once "class/crudPeriode.php";
$crud=new crudPeriode();

$stat	= @$_GET['stat'];
$id		= (int)$crud->escapeString(@$_REQUEST['id']);
$pesan	= 0;

$data=array();
$nama_periode="";

if($stat=="ubah") {
	$result = $crud->getPeriodeById($id);
	foreach ($result as $key => $data) {	
		$nama_periode=$data['nama_periode'];
	}
}

if(@$_POST['btn_simpan']) {
	$id				= $crud->escapeString(@$_REQUEST['id']);
	$data[0]		= $crud->escapeString(@$_POST['nama_periode']);

	if($stat=="tambah") {
		$cek=$crud->cekPeriode(" nama_periode='".$data[0]."'");
		if(count($cek)==0) {
			$result = $crud->inputPeriode($data, "tambah", 0);
			if($result==true) {
				?>
				<script language="JavaScript">document.location='?mod=periode'</script>
				<?php
				$_SESSION['con']=1;
			}
		} else {
			?>
			<script language="JavaScript">alert('Periode sudah terdaftar.'); window.history.back();</script>
			<?php
		}
	} elseif($stat=="ubah") {
		$cek=$crud->cekPeriode(" nama_periode='".$data[0]."' AND id_periode<>$id", 0);
		if(count($cek)==0) {
			$result = $crud->inputPeriode($data, "ubah", $id);
			if($result==true) {
				?>
				<script language="JavaScript">document.location='?mod=periode'</script>
				<?php
				$_SESSION['con']=2;
			}
		} else {
			?>
			<script language="JavaScript">alert('Periode sudah terdaftar.'); window.history.back();</script>
			<?php
		}
	}
} elseif($stat=="hapus" && $id!="") {
	$result = $crud->delete($id, 'id_periode', 'saw_periode');
	if($result) {
		?>
		<script language="JavaScript">document.location='?mod=periode'</script>
		<?php
		$_SESSION['con']=3;
	}
}
?>
<div class="col-md-12">
	<div class="card card-primary">

	<div class="card-header">
		<h4 class="m-0"><?php if($stat=="ubah") { echo "Ubah"; } else { echo "Tambah"; } ?> Periode Seleksi</h4>
	</div>

	<form role="form" action="?mod=periode-input&stat=<?php echo $stat; ?>" method="post" enctype="multipart/form-data" id="frInput" name="frInput" class="needs-validation" novalidate>
		<div class="card-body">
			
		<input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
			
			<div class="form-group row">
					<label class="col-lg-2 col-sm-12 col-form-label">Periode Seleksi</label>
					<div class="col-lg-3 col-sm-12">
						<input type="text" name="nama_periode" class="form-control" value="<?php echo $nama_periode; ?>" required>
						<div class="invalid-tooltip">Nama periode harus diisi.</div>
					</div>
			</div>
			<div class="form-group row">	
				<label class="col-lg-2 col-sm-12 col-form-label">&nbsp;</label>
				<div class="col-lg-10 col-sm-12">
					<input type=submit value="Simpan Data" name="btn_simpan" id='btn_simpan' class='btn btn-primary'>
					<input type=button value=Selesai id='btn_batal' class='btn btn-danger' onclick="document.location='./?mod=periode'">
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