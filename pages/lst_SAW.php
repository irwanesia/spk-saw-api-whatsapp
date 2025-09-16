<?php
include_once "class/crudPenilaian.php";
include_once "class/crudAlternatif.php";
include_once "class/crudPeriode.php";
include_once "class/crudKriteria.php";
include_once "class/crudHasil.php";
include_once "class/mSAW.php";

$crud=new crudPenilaian();
$_alternatif=new crudAlternatif();
$_periode=new crudPeriode();
$_kriteria=new crudKriteria();
$_wp=new mSAW();

$periode=(int)@$_GET['periode'];
if($periode==0) {
	$periode=(int)@$_periode->getPeriodeTerbaru()['id_periode'];
}

//Ambil data untuk dihitung
$i_kriteria=[];
$d_kriteria=$_kriteria->getKriteria();
foreach($d_kriteria as $key => $dkriteria){
	$i_kriteria[$dkriteria['id_kriteria']]=['nama'=>$dkriteria['nama_kriteria'], 'tipe'=>$dkriteria['nilai_atribut'], 'bobot'=>$dkriteria['bobot']];
}

$i_alternatif=[]; $i_alternatif_nik=[];
$i_nilai=[];
$result = $_alternatif->getAlternatif($periode);
foreach ($result as $key => $data) {
	$i_alternatif[$data['id_alternatif']]=$data['alternatif'];
	$i_alternatif_nik[$data['id_alternatif']]=$data['nik'];
	foreach($d_kriteria as $key => $dkriteria) { 
		// $nilai=$crud->getPenilaianNilai($data['id_alternatif'], $dkriteria['id_kriteria']);
		// $i_nilai[$data['id_alternatif']][$dkriteria['id_kriteria']]=$nilai;
		// Menjadi ini:
		$nilai_data = $crud->getPenilaianNilai($data['id_alternatif'], $dkriteria['id_kriteria']);
		$i_nilai[$data['id_alternatif']][$dkriteria['id_kriteria']] = $nilai_data[0]['nilai'] ?? 0;
		// atau jika ingin nilai_asli:
		// $i_nilai[$data['id_alternatif']][$dkriteria['id_kriteria']] = $nilai_data[0]['nilai_asli'] ?? 0;
	}
}

$jml_kriteria=count($i_kriteria);
$jml_alternatif=count($i_alternatif);
$hasil=[];
if($jml_kriteria>0 && $jml_alternatif>0){
	$hasil=$_wp->SAW($i_kriteria, $i_alternatif, $i_nilai);
}
?>
<div class="col-md-12">
	<div class="card card-primary">
	<div class="card-header">
		<h4 class="m-0">Seleksi <small>Perhitungan Metode SAW</small></h4>
	</div>
	<div class="card-body table-responsive">
		<?php 
			$con="";
			if(@$_GET['con'] != "") { ?>
				<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="icon fa fa-check"></i>
					<?php 
					if(@$_GET['con']==1) { echo "Data berhasil ditambah."; }
					elseif(@$_GET['con']==2) { echo "Data berhasil diubah."; }
					elseif(@$_GET['con']==3) { echo "Data berhasil dihapus."; }
					?>
				</div>
			<?php } ?>

			<?php if($periode) { ?>
				<table class="" width="100%" cellspacing="0" style="border-bottom: 1px dotted #E4E4E4; margin-bottom: 10px;">
					<tr>
						<td>   
						<form action="" method="get" id="frmCari">
						<input type="hidden" name="mod" value="wp" />        
						<div class="form-group row">
							<label class="col-lg-1 col-form-label"><b>Periode</b></label>
							<div class="col-lg-3">
								<div class="input-group mb-3">
									<select name="periode" class="form-control" data-error="" required>
									<?php
									$result = $_periode->getPeriode();
									foreach ($result as $key => $data) {
									?>
									<option value="<?php echo $data['id_periode']; ?>" <?php if($data['id_periode']==$periode) { echo "selected"; } ?>><?php echo $data['nama_periode']; ?></option>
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
			
			
				<?php if($jml_kriteria>0 && $jml_alternatif>0){ ?>
				<h6 class="text-primary">Nilai Awal Penerima Bansos</h6>
				<table class="table table-striped" id="tabel_data_simple1" width="100%" cellpadding="4" cellspacing="0">
					<thead>
						<tr>
							<th width="5%" class="no_sort" rowspan="2">No</th>
							<th width="8%" rowspan="2">NIK</th>
							<th width="20%" rowspan="2">Calon Penerima Bansos</th>
							<th colspan="<?php echo $jml_kriteria; ?>" style="text-align: center;">Kriteria</th>
						</tr>
						<tr>
							<?php foreach($i_kriteria as $key => $dkriteria) { ?>
							<th><?php echo $dkriteria['nama']; ?></th>
							<?php } ?>
						</tr>
					</thead>
					<tbody>
						<?php
						$no=0;
						foreach ($i_alternatif as $key => $nama) {
							$no++; ?>
							<tr>
								<td><?php echo $no; ?></td>
								<td><?php echo $i_alternatif_nik[$key]; ?></td>
								<td><?php echo $nama; ?></td>
								<?php 
								foreach($i_kriteria as $key2 => $dkriteria) { 
									$nilai=$i_nilai[$key][$key2];
								?>
								<td><?php echo $nilai; ?></td>
								<?php } ?>
							</tr>
						<?php } ?>
					</tbody>
				</table>

				<h6 class="text-primary">Nilai Normalisasi</h6>
				<table class="table table-striped" id="tabel_data_simple1" width="100%" cellpadding="4" cellspacing="0">
					<thead>
						<tr>
							<th width="5%" class="no_sort" rowspan="2">No</th>
							<th width="8%" rowspan="2">NIK</th>
							<th width="20%" rowspan="2">Calon Penerima Bansos</th>
							<th colspan="<?php echo $jml_kriteria; ?>" style="text-align: center;">Kriteria</th>
						</tr>
						<tr>
							<?php foreach($i_kriteria as $key => $dkriteria) { ?>
							<th><?php echo $dkriteria['nama']."<br><span class='text-primary'>Bobot : ".$dkriteria['bobot']."</span>"; ?></th>
							<?php } ?>
						</tr>
					</thead>
					<tbody>
						<?php
						$no=0;
						foreach ($i_alternatif as $key => $nama) {
							$no++; ?>
							<tr>
								<td><?php echo $no; ?></td>
								<td><?php echo $i_alternatif_nik[$key]; ?></td>
								<td><?php echo $nama; ?></td>
								<?php 
								foreach($i_kriteria as $key2 => $dkriteria) { 
									$nilai=$hasil['nilai_Normal'][$key][$key2];
								?>
								<td><?php echo $lib->angka_des($nilai, 3); ?></td>
								<?php } ?>
							</tr>
						<?php } ?>
					</tbody>
				</table>

				<h6 class="text-primary">Nilai Normalisasi Terbobot</h6>
				<table class="table table-striped" id="tabel_data_simple1" width="100%" cellpadding="4" cellspacing="0">
					<thead>
						<tr>
							<th width="5%" class="no_sort" rowspan="2">No</th>
							<th width="8%" rowspan="2">NIK</th>
							<th width="20%" rowspan="2">Calon Penerima Bansos</th>
							<th colspan="<?php echo $jml_kriteria; ?>" style="text-align: center;">Kriteria</th>
						</tr>
						<tr>
							<?php foreach($i_kriteria as $key => $dkriteria) { ?>
							<th><?php echo $dkriteria['nama']; ?></th>
							<?php } ?>
						</tr>
					</thead>
					<tbody>
						<?php
						$no=0;
						foreach ($i_alternatif as $key => $nama) {
							$no++; ?>
							<tr>
								<td><?php echo $no; ?></td>
								<td><?php echo $i_alternatif_nik[$key]; ?></td>
								<td><?php echo $nama; ?></td>
								<?php 
								foreach($i_kriteria as $key2 => $dkriteria) { 
									$nilai=$hasil['nilai_Normal_Terbobot'][$key][$key2];
								?>
								<td><?php echo $lib->angka_des($nilai, 3); ?></td>
								<?php } ?>
							</tr>
						<?php } ?>
					</tbody>
				</table>

				<h6 class="text-primary">Nilai Preferensi V (Hasil Perankingan)</h6>
				<!-- proses simpan ranking -->
				<?php
				// Simpan hasil ranking ke database
				$crudHasil = new crudHasil();

				
				// Simpan ranking baru
				$no = 0;
				arsort($hasil['nilai_V']);
				foreach ($hasil['nilai_V'] as $id => $nilai) {
					$no++;
					// Hapus ranking sebelumnya untuk periode yang sama (jika ada)
					$crudHasil->hapusRankingByID($id);
					
					$data_ranking = array(
						'id_alternatif' => $id,
						'nilai_V' => $nilai,
						'ranking' => $no
					);
					
					$crudHasil->simpanRanking($data_ranking);
				}
				?>
				<table class="table table-striped" id="tabel_data_simple2" width="100%" cellpadding="4" cellspacing="0">
					<thead>
						<tr>
							<th width="5%" class="no_sort" rowspan="2">Rank</th>
							<th width="8%" rowspan="2">NIK</th>
							<th width="20%" rowspan="2">Calon Penerima Bansos</th>
							<th width="75%" rowspan="2"><b>Nilai V (Skor)</b></th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no=0;
						arsort($hasil['nilai_V']);
						foreach ($hasil['nilai_V'] as $id => $nilai) {
							$no++; ?>
							<tr>
								<td><?php echo $no; ?></td>
								<td><?php echo $i_alternatif_nik[$id]; ?></td>
								<td><?php echo $i_alternatif[$id]; ?></td>
								<td><b class="text-success"><?php echo $lib->angka_des($nilai, 4); ?></b></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			<?php } ?> <!-- end proses simpan ranking -->

		<?php } else { ?>
			<div class="alert alert-danger" role="alert">
				<h5>Belum dapat dihitung</h5>
				Untuk dapat dihitung harus sudah ada penilaian pada periode terpilih dan kriteria sudah disetting.		
			</div>		
		<?php } ?>
		
	</div><!-- /.card-body -->
	</div><!-- /.card -->
</div><!-- /.col -->