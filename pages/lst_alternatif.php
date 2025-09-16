<?php
include_once "class/crudAlternatif.php";
include_once "class/crudPeriode.php";
include_once "class/crudPenilaian.php";
include_once "class/crudSubkriteria.php";
$crud=new crudAlternatif();
$_kriteriapenilaian=new crudPenilaian();
$_periode=new crudPeriode();
$_subkriteria=new crudSubkriteria();

// Ambil parameter periode dari URL
$periode = (int)@$_GET['periode'];

// Jika tidak ada periode yang dipilih, ambil periode terbaru
if($periode == 0) {
    $periode_terbaru = $_periode->getPeriodeTerbaru();
    $periode = $periode_terbaru ? (int)$periode_terbaru['id_periode'] : 0;
}

// Ambil data ranking berdasarkan periode
// $hasil_ranking = array();
// if($periode > 0) {
//     $hasil_ranking = $_hasil->getRankingByPeriode($periode);
// }
?>

<div class="col-md-12">
	<div class="card card-primary">
	<div class="card-header">
		<h4 class="m-0">Daftar Calon Penerima Bansos</h4>
	</div>

	<div class="card-body table-responsive">
		<?php 
			if(@$_SESSION['con']!="") { ?>
				<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="icon fa fa-check"></i>
					<?php 
					if(@$_SESSION['con']==1) { echo "Data berhasil ditambah."; }
					elseif(@$_SESSION['con']==2) { echo "Data berhasil diubah."; }
					elseif(@$_SESSION['con']==3) { echo "Data berhasil dihapus."; }
					?>
				</div>
		<?php unset($_SESSION['con']); } ?>

			<table class="" width="100%" cellspacing="0" style="border-bottom: 1px dotted #E4E4E4; margin-bottom: 10px;">
                <tr>
                    <td>   
                    <form action="" method="get" id="frmCari">
                    <input type="hidden" name="mod" value="alternatif" /> <!-- Ubah dari "wp" ke "laporan" -->
                    <div class="form-group row">
                        <label class="col-lg-1 col-form-label"><b>Periode</b></label>
                        <div class="col-lg-3">
                            <div class="input-group mb-3">
                                <select name="periode" class="form-control" required onchange="this.form.submit()">
									<option value="" selected disabled>- Pilih Periode -</option>
									<?php
									$result = $_periode->getPeriode();
									foreach ($result as $key => $data) {
										$selected = ($data['id_periode'] == $periode) ? "selected" : "";
										echo "<option value='{$data['id_periode']}' $selected>{$data['nama_periode']}</option>";
									}
									?>
                                </select>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-info" title="Tampilkan Data">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>	
                    </div>
                    </form>       
                    </td>
                </tr>
            </table>			  
			<table class="table table-striped" id="tabel_data" width="100%" cellpadding="0" cellspacing="0">
				<thead>
					<tr>
						<th width="5%" class="no_sort">No</th>
						<th width="20%">NIK</th>
						<th width="40%">Nama Calon Bansos</th>
						<th width="40%">Kriteria Penrima Bansos</th>
						<th width="30%">No WhatsApp</th>
						<th width="40%">Alamat</th>
						<th width="35%">Terdaftar</th>
						<th width="30%" class="no_sort">
							<a href="?mod=alternatif-input&stat=tambah&periode=<?php echo $periode; ?>" class="btn btn-primary btn-sm"><div style="width:52px;"><i class="fa fa-plus"></i></div></a>
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no=0;
					$result = $crud->getAlternatif($periode);
					foreach ($result as $key => $data) {
						$no++; ?>
						<tr>
							<td><?php echo $no; ?></td>
							<td><?php echo $data['nik']; ?></td>
							<td><?php echo $data['alternatif']; ?></td>
							<td>
								<table class="table-borderless ">
									<?php $kriteria = $_kriteriapenilaian->getKriteriaByAlternatif($data['id_alternatif']) ?>
									<?php if($kriteria) : ?>
										<?php foreach($kriteria as $k) : ?>
											<tr>
												<td><?= $k['nama_kriteria'] ?></td>
												<td> : </td>
												<td><?= $k['nilai_asli'] ?></td>
											</tr>
										<?php endforeach ?>
									<?php endif ?>
								</table>
							</td>
							<td><?php echo $data['no_whatsapp']; ?></td>
							<td><?php echo $data['alamat']; ?></td>
							<td><?php echo date("d/m/Y H:i", strtotime($data['terdaftar'])); ?>
						</td>
							<td>
								<a href="?mod=alternatif-input&stat=ubah&periode=<?php echo $periode; ?>&id=<?php echo $data['id_alternatif']; ?>" class="btn btn-success btn-sm" title="Ubah"><i class="far fa-edit"></i></a>
								<a href="javascript:void(0);" class="btn btn-danger btn-sm openHapus" title="Hapus" data-title="<?php echo $data['alternatif']; ?>" data-href="?mod=alternatif-input&stat=hapus&periode=<?php echo $periode; ?>&id=<?php echo $data['id_alternatif']; ?>"><i class="far fa-trash-alt"></i></a>                          
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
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