<?php
session_start();
include_once "class/crudLogin.php";
$crud=new crudLogin();

$tipe=$crud->escapeString(@$_POST['tipe']);
$username=$crud->escapeString(@$_POST['username']);
$password=md5(@$_POST['password']);

$cek=$crud->getLogin($username, $password);
if(count((is_countable($cek)?$cek:[]))==0) {
	header("location:login.php?false=04");
} else {
	foreach ($cek as $key => $data) {
		$_SESSION['ses_saw_id']=$data['id_pengguna'];
		$_SESSION['ses_saw_user']=$data['username'];
		$_SESSION['ses_saw_nama']=$data['nama'];
		$_SESSION['ses_saw_tipe']=$data['tipe'];
		header("location:./");
	}
}
?>