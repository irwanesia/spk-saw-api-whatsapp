<?php
include_once "class/crudKriteria.php";
$crud=new crudKriteria();
?>

<!-- <div class="row"> -->
	<div class="col-12">
		<div class="card card-primary">
		<div class="card-header">
			<h4 class="m-0">Daftar Kriteria</h4>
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

				<table class="table table-striped" id="tabel_data" width="100%" cellpadding="4" cellspacing="0">
					<thead>
						<tr>
							<th width="5%" class="no_sort">No</th>
							<th width="15%">Kode</th>
							<th width="30%">Nama Kriteria</th>
							<th width="15%">Nilai Atribut</th>
							<th width="30%">Bobot</th>
							<th width="5%" class="no_sort">
								<a href="?mod=kriteria-input&stat=tambah" class="btn btn-primary btn-sm"><div style="width:52px;"><i class="fa fa-plus"></i></div></a>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no=0;
						$result = $crud->getKriteria();
						foreach ($result as $key => $data) {
							$no++; ?>
							<tr>
								<td><?= $no; ?></td>
								<td><?= $data['kode']; ?></td>
								<td><?= $data['nama_kriteria']; ?></td>
								<td><?= $data['nilai_atribut']; ?></td>
								<td><?= $data['bobot']; ?></td>
								<td width="40">
									<a href="?mod=kriteria-input&stat=ubah&id=<?= $data['id_kriteria']; ?>" class="btn btn-success btn-sm" title="Ubah"><i class="far fa-edit"></i></a>
									<a href="javascript:void(0);" class="btn btn-danger btn-sm openHapus" title="Hapus" data-title="<?= $data['nama_kriteria']; ?>" data-href="?mod=kriteria-input&stat=hapus&id=<?php echo $data['id_kriteria']; ?>"><i class="far fa-trash-alt"></i></a>                          
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div><!-- /.card-body -->
		</div><!-- /.card -->
	</div><!-- /.col -->
<!-- </div> -->

<div class="col-12">
	<div class="card p-3">
		<h3>Sub kriteria</h3>
	</div>
	<div class="row">
		<?php foreach ($result as $key => $data) : ?>
			<div class="col-md-6">
				<div class="card card-primary">
					<div class="card-header">
						<h4 class="m-0">Kriteria <?= $data['nama_kriteria'] ?></h4>
					</div>
					<div class="card-body table-responsive">
						<table class="table table-striped" width="100%" cellpadding="4" cellspacing="0">
							<thead>
								<tr>
									<th width="5%" class="no_sort">No</th>
									<th width="30%">Nama Subkriteria</th>
									<th width="15%">Nilai</th>
									<th width="5%" class="no_sort">
										<a href="?mod=subkriteria-input&id_kriteria=<?= $data['id_kriteria'] ?>&stat=tambah" class="btn btn-primary btn-sm"><div style="width:52px;"><i class="fa fa-plus"></i></div></a>
									</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no=0;
								$subkriteria = $crud->getSubkriteriaByIdKriteria($data['id_kriteria']);
								foreach ($subkriteria as $key => $row) {
									$no++; ?>
									<tr>
										<td><?= $no; ?></td>
										<td><?= $row['nama_subkriteria']; ?></td>
										<td><?= $row['nilai']; ?></td>
										<td width="40">
											<!-- Di bagian tombol ubah -->
											<a href="?mod=subkriteria-input&stat=ubah&id=<?= $row['id']; ?>&id_kriteria=<?= $data['id_kriteria']; ?>" class="btn btn-success btn-sm" title="Ubah">
												<i class="far fa-edit"></i>
											</a>
											<!-- Di bagian tombol hapus -->
											<a href="javascript:void(0);" class="btn btn-danger btn-sm openHapus" title="Hapus" 
											data-title="<?= $row['nama_subkriteria']; ?>" 
											data-href="?mod=subkriteria-input&stat=hapus&id=<?= $row['id']; ?>&id_kriteria=<?= $data['id_kriteria']; ?>">
												<i class="far fa-trash-alt"></i>
											</a>                          
										</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		<?php endforeach ?>
	</div>
</div>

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