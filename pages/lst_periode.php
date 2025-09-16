<?php
include_once "class/crudPeriode.php";
$crud=new crudPeriode();
?>
<div class="col-md-12">
	<div class="card card-primary">
	<div class="card-header">
		<h4 class="m-0">Daftar Periode Seleksi <small>| Agar seleksi dapat dilakukan berkali-kali</small></h4>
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

			<table class="table table-striped" id="tabel_data" width="100%" border="0" cellpadding="4" cellspacing="0">
				<thead>
					<tr>
						<th width="5%" class="no_sort">No</th>
						<th width="90%">Periode Seleksi</th>
						<th width="5%" class="no_sort">
							<a href="?mod=periode-input&stat=tambah" class="btn btn-primary btn-sm"><div style="width:52px;"><i class="fa fa-plus"></i></div></a>
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no=0;
					$result = $crud->getPeriode();
					foreach ($result as $key => $data) {
						$no++; ?>
						<tr>
							<td><?php echo $no; ?></td>
							<td><?php echo $data['nama_periode']; ?></td>
							<td>
								<a href="?mod=periode-input&stat=ubah&id=<?php echo $data['id_periode']; ?>" class="btn btn-success btn-sm" title="Ubah"><i class="far fa-edit"></i></a>
								<a href="javascript:void(0);" class="btn btn-danger btn-sm openHapus" title="Hapus" data-title="<?php echo $data['nama_periode']; ?>" data-href="?mod=periode-input&stat=hapus&id=<?php echo $data['id_periode']; ?>"><i class="far fa-trash-alt"></i></a>                          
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