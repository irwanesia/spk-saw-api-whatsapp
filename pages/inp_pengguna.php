<?php
include_once "class/crudPengguna.php";
$crud=new crudPengguna();

$stat	= @$_GET['stat'];
$id		= (int)$crud->escapeString(@$_REQUEST['id']);

$nama=""; $username=""; $tipe=0; $data=array();

if($stat=="ubah") {
	$result = $crud->getPenggunaById($id);
	foreach ($result as $key => $data) {	
		$nama=$data['nama'];
		$username=$data['username'];
		$tipe=$data['tipe'];
	}
}

if(@$_POST['btn_simpan']) {
	$id				= $crud->escapeString(@$_REQUEST['id']);
	$data[0]		= $crud->escapeString(@$_POST['nama']);
	$data[1]		= $crud->escapeString(@$_POST['username']);
	$data[2]		= md5($crud->escapeString(@$_POST['pass']));
	$data[3]		= (int)@$_POST['tipe'];
	$data[4]		= $crud->escapeString(@$_POST['pass']);

	if(trim(@$_POST['pass'])!=trim(@$_POST['pass2'])){
		$_SESSION['pesan'][]="Password dan Ulangi Password tidak sama.";
		?>
		<script language="JavaScript">window.history.back();</script>
		<?php
		exit;
	}
	
	if($stat=="tambah") {
		$cek=$crud->cekPengguna(" username='".$data[1]."'");
		if(count($cek)==0) {
			$result = $crud->inputPengguna($data, "tambah", 0);
			?>
			<script language="JavaScript">document.location='?mod=pengguna'</script>
			<?php
			$_SESSION['con']=1;
		} else {
			$_SESSION['pesan'][]="Username sudah terdaftar."
			?>
			<script language="JavaScript">window.history.back();</script>
			<?php
			exit;
		}
	} elseif($stat=="ubah") {
		$cek=$crud->cekPengguna(" username='".$data[1]."' AND id_pengguna<>$id", 0);
		if(count($cek)==0) {
			$result = $crud->inputPengguna($data, "ubah", $id);
			?>
			<script language="JavaScript">document.location='?mod=pengguna'</script>
			<?php
			$_SESSION['con']=2;
		} else {
			$_SESSION['pesan'][]="Username sudah terdaftar."
			?>
			<script language="JavaScript">window.history.back();</script>
			<?php
			exit;
		}
	}
} elseif($stat=="hapus" && $id!="") {
	$result = $crud->delete($id, 'id_pengguna', 'saw_pengguna');
	if($result) {
		?>
		<script language="JavaScript">document.location='?mod=pengguna'</script>
		<?php
		$_SESSION['con']=3;
	}
}
?>
<div class="col-md-12">
	<div class="card card-primary">
	<div class="card-header">
		<h4 class="m-0"><?php if($stat=="ubah") { echo "Ubah"; } else { echo "Tambah"; } ?> Pengguna</h4>
	</div>
	<div class="card-body">
		<?php 
		if(is_countable(@$_SESSION['pesan'])==1){
		if(count(@$_SESSION['pesan'])>0){ ?>
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<?php $pesan=implode("<br>", $_SESSION['pesan']); echo $pesan; ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		</div>
		<?php unset($_SESSION['pesan']); }} ?>
		<form action="?mod=pengguna-input&stat=<?php echo $stat; ?>" method="post" enctype="multipart/form-data" id="frInput" name="frInput" data-toggle="validator" class="needs-validation" novalidate>
			<input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Nama Lengkap</label>
				<div class="col-lg-3 col-sm-12">
					<input type="text" name="nama" class="form-control" data-error="Nama harus diisi." value="<?php echo $nama; ?>" required>
					<div class="invalid-tooltip">Nama harus diisi</div>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Username</label>
				<div class="col-lg-3 col-sm-12">
					<input type="text" name="username" class="form-control" minlength="5" data-error="Minimal 5 karakter" <?php if($stat=="ubah") { echo "readonly"; } ?> value="<?php echo $username; ?>" required>
					<div class="invalid-tooltip">Minimal 5 karakter</div>					
				</div>
			</div>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Password</label>
				<div class="col-lg-3 col-sm-12">
					<input id="pass" name="pass" class="form-control"  type="password" <?php if($stat!="ubah") { ?> minlength="5" data-error="Minimal 5 karakter" required <?php } else { ?> placeholder="Kosongkan jika tdk diubah" <?php } ?>>
					<div class="invalid-tooltip">Minimal 5 karakter</div>					
				</div>
			</div>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Ulangi Password</label>
				<div class="col-lg-3 col-sm-12">
					<input name="pass2" class="form-control" type="password" id=pass2 match="#pass" <?php if($stat!="ubah") { ?> minlength="5" data-error="Password tidak sama" required <?php } else { ?> placeholder="Kosongkan jika tdk diubah" <?php } ?>>
					<div class="invalid-tooltip">MInimal 5 karakter</div>					
				</div>
			</div>
			<div class="form-group row">
				<label class="col-lg-2 col-sm-12 col-form-label">Tipe</label>
				<div class="col-lg-3 col-sm-12">
					<select name="tipe" class="form-control" data-error="Pilih dahulu" required style="width:100%; padding:6px 5px;" required>
						<option value="">- Pilih -</option>
						<option value="1" <?php if($tipe==1) { echo "selected"; } ?>>Admin</option>
						<option value="2" <?php if($tipe==2) { echo "selected"; } ?>>Kepala Desa</option>
						<option value="3" <?php if($tipe==3) { echo "selected"; } ?>>Ketua RT</option>
					</select>
					<div class="invalid-tooltip">Silahkan pilih</div>					
				</div>
			</div>
			<div class="form-group row row">	
				<label class="col-lg-2 col-sm-12 col-form-label">&nbsp;</label>
				<div class="col-lg-10 col-sm-12">
					<input type=submit value="Simpan Data" name="btn_simpan" id='btn_simpan' class='btn btn-primary'>
					<input type=button value=Selesai id='btn_batal' class='btn btn-danger' onclick="document.location='./?mod=pengguna'">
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



			var pass1 = document.getElementById('pass');
			var pass2 = document.getElementById('pass2');
			pass1.addEventListener('keyup', function(event) {
				if (pass1.value != pass2.value){
					event.preventDefault();
				}
				forms.classList.add('was-validated');
			}, false);

			pass2.addEventListener('keyup', function(event) {
				if (pass1.value != pass2.value){
					event.preventDefault();
				}
				forms.classList.add('was-validated');
			}, false);


		}, false);
	})();
</script>		