<?php
include_once "class/crudHome.php";
include_once "class/library.php";

$crud=new crudHome();
$lib=new library();
$jml=$crud->jmlJml();
?>


<div class="col-md-12 col-xl-12">

	<div class="row">
		
		<div class="col-md-3 col-xl-3 col-6">
			<!-- widget primary card start -->
			<div class="card flat-card widget-primary-card">
				<div class="row-table">
					<div class="col-sm-3 card-body">
						<i class="feather icon-users"></i>
					</div>
					<div class="col-sm-9">
						<h4><?php echo $lib->angka($jml['alternatif']); ?></h4>
						<h6>Calon Bansos</h6>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3 col-xl-3 col-6">
			<!-- widget primary card start -->
			<div class="card flat-card widget-purple-card">
				<div class="row-table">
					<div class="col-sm-3 card-body">
						<i class="feather icon-edit"></i>
					</div>
					<div class="col-sm-9">
						<h4><?php echo $lib->angka($jml['penilaian']); ?></h4>
						<h6>Penilaian</h6>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3 col-xl-3 col-6">
			<!-- widget primary card start -->
			<div class="card flat-card widget-primary-card">
				<div class="row-table">
					<div class="col-sm-3 card-body">
						<i class="feather icon-list"></i>
					</div>
					<div class="col-sm-9">
						<h4><?php echo $lib->angka($jml['kriteria']); ?></h4>
						<h6>Kriteria Seleksi</h6>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3 col-xl-3 col-6">
			<!-- widget primary card start -->
			<div class="card flat-card widget-purple-card">
				<div class="row-table">
					<div class="col-sm-3 card-body">
						<i class="feather icon-layers"></i>
					</div>
					<div class="col-sm-9">
						<h4><?php echo $lib->angka($jml['periode']); ?></h4>
						<h6>Periode Seleksi</h6>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12 col-xl-12">
			<div class="">
				<div class="">
					<h5 class="card-title"></h5>
					<p class="card-text">
					</p>
					<p class="card-text"><b class="text-muted"> <a href="./?mod=kriteria"></a></b></p>
				</div>
				<img class="img-fluid card-img-bottom" src="assets/images/unnamed.jpg" alt="SPK Metode SAW" style="opacity: .8;">
			</div>
		</div>
	</div>
	

</div>