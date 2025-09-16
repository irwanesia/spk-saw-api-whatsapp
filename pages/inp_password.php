<?php
include_once "class/crudLogin.php";
$crud=new crudLogin();

$stat	= @$_GET['stat'];
$cek=0; $warning=""; $sukses=0;
if(@$_POST['btn_simpan']) {
	$pass0			=$crud->escapeString(@$_POST['pass0']);
	$pass1			=$crud->escapeString(@$_POST['pass1']);
	$pass2			=$crud->escapeString(@$_POST['pass2']);
	$pass_baru		=md5($pass0);

	$pass_lama="";
	$cekPass=$crud->getUser($id_user, $tipe_user);
	foreach ($cekPass as $key => $data) {
		$pass_lama=$data['password'];
	}
	
	if ($pass_lama!=$pass_baru) { // if file not chosen
		$warning="Password lama yang Anda masukkan salah.<br>";
		$cek=1;
	}
	if (strlen($pass1)<5) { // if file not chosen
		$warning.="Password minimum 5 karakter.<br>";
		$cek=1;
	}
	if ($pass1!=$pass2) { // if file not chosen
		$warning.="Password baru dan ulangi password TIDAK SAMA.<br>";
		$cek=1;
	}
	
	if ($cek==0) {
		//Password Baru
		$pass_en=md5($pass1);
		$result = $crud->inputPassword($pass_en, $id_user);
		$warning="Password berhasil diubah, silahkan Anda klik <a href='logout.php'>Logout</a> ini." ;
		$sukses=1;
	}
}
?>
<div class="col-md-12">
	<div class="card card-primary">
	<div class="card-header">
		<h4 class="m-0">Ubah Password</h4>
	</div>

	<div class="card-body">
		<?php 
			if($warning!="") { ?>
				<div class="alert alert-<?php if($sukses==1) { echo "success"; } else { echo "warning"; } ?> alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="icon fa fa-check"></i>
					<?php 
					echo $warning;
					?>
				</div>
		<?php } ?>
		<form action="?mod=password" method="post" enctype="multipart/form-data" id="frInput" name="frInput" data-toggle="validator">
		<table class="tabel_form" width="100%" cellspacing="0">
			<tr>
				<td width="19%">                  
				<div class="form-group">
					<label class="col-sm-3">Password Lama</label>
					<div class="col-sm-5">
						<input type="password" name="pass0" class="form-control input-sm" data-minlength="5" data-error="Minimal 5 karakter" value="" required>
						<div class="help-block with-errors"></div>
					</div>
				</div>
				</td>
			</tr>

			<tr>
				<td width="19%">                  
				<div class="form-group">
					<label class="col-sm-3">Password Baru</label>
					<div class="col-sm-5">
						<input id="pass1" name="pass1" type="password" class="form-control input-sm" data-minlength="5" data-error="Minimal 5 karakter" required>
						<div class="help-block with-errors"></div>
					</div>
				</div>
				</td>
			</tr>
			<tr>
				<td width="19%">                  
				<div class="form-group">
					<label class="col-sm-3">Ulangi Password Baru</label>
					<div class="col-sm-5">
						<input name="pass2" type="password" class="form-control input-sm" data-match="#pass1" data-minlength="5" data-error="Password tidak sama" required>
						<div class="help-block with-errors"></div>
					</div>
				</div>
				</td>
			</tr>
			<tr>
			<td>
				<label class="col-sm-3"></label>
				<div class="col-sm-4">
				<input type=submit value=Simpan name="btn_simpan" id='btn_simpan' class='btn btn-primary'>
				<input type=button value=Kembali id='btn_batal' class='btn btn-warning' onclick='self.history.back()'>
				</div>
			</td>
			</tr>
		</table>
		</form>
	</div><!-- /.card-body -->
	</div><!-- /.card -->
</div><!-- /.col -->