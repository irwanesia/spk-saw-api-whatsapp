<?php
include_once "class/crudSubkriteria.php";
include_once "class/crudKriteria.php";
$crud = new crudSubkriteria();
$crudKriteria = new crudKriteria();

$stat = @$_GET['stat'];
$id = (int)$crud->escapeString(@$_REQUEST['id']);
$id_kriteria = (int)$crud->escapeString(@$_REQUEST['id_kriteria']);
$pesan = 0;

$data = array();
$nama_subkriteria = ""; 
$nilai = "";
$nama_kriteria = "";

// Validasi: Pastikan id_kriteria tersedia untuk mode tambah
if ($stat == "tambah" && $id_kriteria == 0) {
    echo "<script>alert('Kriteria tidak valid.'); document.location='?mod=kriteria';</script>";
    exit();
}

if ($stat == "ubah") {
    $result = $crud->getSubkriteriaById($id);
    if (count($result) > 0) {
        $data = $result[0];
        $id_kriteria = $data['id_kriteria'];    
        $nama_subkriteria = $data['nama_subkriteria'];
        $nilai = $data['nilai'];
    } else {
        echo "<script>alert('Data subkriteria tidak ditemukan.'); document.location='?mod=kriteria';</script>";
        exit();
    }
}

// Ambil data kriteria
$kriteria_data = $crudKriteria->getKriteriaById($id_kriteria);
if (count($kriteria_data) > 0) {
    $nama_kriteria = $kriteria_data[0]['nama_kriteria'];
} else {
    echo "<script>alert('Kriteria tidak ditemukan.'); document.location='?mod=kriteria';</script>";
    exit();
}

if (@$_POST['btn_simpan']) {
    $id = $crud->escapeString(@$_REQUEST['id']);
    $id_kriteria_post = $crud->escapeString(@$_POST['id_kriteria']);
    $nama_subkriteria_post = $crud->escapeString(@$_POST['nama_subkriteria']);
    $nilai_post = $crud->escapeString(@$_POST['nilai']);

    $data = array($id_kriteria_post, $nama_subkriteria_post, $nilai_post);

    if ($stat == "tambah") {
        // Cek apakah subkriteria dengan nama yang sama sudah ada untuk kriteria ini
        $cek = $crud->cekSubkriteria("id_kriteria = '$id_kriteria_post' AND nama_subkriteria = '$nama_subkriteria_post'");
        if (count($cek) == 0) {
            $result = $crud->inputSubkriteria($data, "tambah", 0);
            if ($result) {
                $_SESSION['con'] = 1;
                echo "<script>document.location='?mod=kriteria'</script>";
                exit();
            } else {
                echo "<script>alert('Gagal menambahkan subkriteria.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Subkriteria dengan nama tersebut sudah terdaftar untuk kriteria ini.'); window.history.back();</script>";
        }
    } elseif ($stat == "ubah") {
        // Cek duplikat, kecuali untuk data yang sedang diubah
        $cek = $crud->cekSubkriteria("id_kriteria = '$id_kriteria_post' AND nama_subkriteria = '$nama_subkriteria_post' AND id <> $id");
        if (count($cek) == 0) {
            $result = $crud->inputSubkriteria($data, "ubah", $id);
            if ($result) {
                $_SESSION['con'] = 2;
                echo "<script>document.location='?mod=kriteria'</script>";
                exit();
            } else {
                echo "<script>alert('Gagal mengubah subkriteria.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Subkriteria dengan nama tersebut sudah terdaftar untuk kriteria ini.'); window.history.back();</script>";
        }
    }
} elseif ($stat == "hapus" && $id != "") {
    // Ambil id_kriteria sebelum menghapus untuk redirect
    $subkriteria_data = $crud->getSubkriteriaById($id);
    $id_kriteria_redirect = count($subkriteria_data) > 0 ? $subkriteria_data[0]['id_kriteria'] : 0;
    
    $result = $crud->delete($id, 'id', 'saw_subkriteria');
    if ($result) {
        $_SESSION['con'] = 3;
        echo "<script>document.location='?mod=kriteria'</script>";
        exit();
    }
}
?>

<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h4 class="m-0"><?php echo ($stat == "ubah") ? "Ubah" : "Tambah"; ?> Subkriteria</h4>
        </div>

        <form role="form" action="?mod=subkriteria-input&stat=<?php echo $stat; ?>&id=<?php echo $id; ?>&id_kriteria=<?php echo $id_kriteria; ?>" method="post" enctype="multipart/form-data" id="frInput" name="frInput" class="needs-validation" novalidate>
            <div class="card-body">
                <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
                <input type='hidden' name='id_kriteria' id='id_kriteria' value='<?php echo $id_kriteria; ?>'>
                
                <div class="form-group row">
                    <label class="col-lg-2 col-sm-12 col-form-label">Kriteria</label>
                    <div class="col-lg-5 col-sm-12">
                        <input type="text" class="form-control" value="<?= htmlspecialchars($nama_kriteria); ?>" readonly>
                        <!-- <div class="form-text">Kriteria yang dipilih</div> -->
                    </div>
                </div>
                
                <div class="form-group row">
                    <label class="col-lg-2 col-sm-12 col-form-label">Nama Subkriteria</label>
                    <div class="col-lg-5 col-sm-12">
                        <input type="text" name="nama_subkriteria" class="form-control" value="<?php echo htmlspecialchars($nama_subkriteria); ?>" required>
                        <div class="invalid-tooltip">Nama subkriteria harus diisi.</div>
                    </div>
                </div>
                
                <div class="form-group row">
                    <label class="col-lg-2 col-sm-12 col-form-label">Nilai</label>
                    <div class="col-lg-3 col-sm-12">
                        <input type="number" name="nilai" min="1" max="5" step="1" class="form-control" value="<?php echo $nilai; ?>" required>
                        <div class="invalid-tooltip">Harus diisi antara 1 - 5.</div>
                    </div>
                </div>
                
                <div class="form-group row">    
                    <label class="col-lg-2 col-sm-12 col-form-label">&nbsp;</label>
                    <div class="col-lg-10 col-sm-12">
                        <input type="submit" value="Simpan Data" name="btn_simpan" id='btn_simpan' class='btn btn-primary'>
                        <input type="button" value="Batal" id='btn_batal' class='btn btn-danger' onclick="document.location='./?mod=kriteria'">
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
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