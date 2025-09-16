<?php
session_start();
ini_set('date.timezone', 'Asia/Jakarta');
include_once "class/validasi.php";
include_once "class/library.php";
$lib=new library();
$mod=@$_GET['mod'];
$validasi=new validasi();
$id_user=(int)@$_SESSION['ses_saw_id'];
if(@$_SESSION['ses_saw_user']=="")
{ 
	header("location:login.php");
} else { 
	$tipe_user_nama="";
	$tipe_user=0;
	if(@$_SESSION['ses_saw_tipe']==1) { $tipe_user_nama="Admin"; $tipe_user=1; }
	elseif(@$_SESSION['ses_saw_tipe']==2) { $tipe_user_nama="Kepala Desa"; $tipe_user=2; }
	elseif(@$_SESSION['ses_saw_tipe']==3) { $tipe_user_nama="Ketua RT"; $tipe_user=3; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Aplikasi SPK Metode SAW</title>
    <!-- HTML5 Shim and Respond.js IE11 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 11]>
    	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    	<![endif]-->
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="description" content="">
	<meta name="keywords" content="metode saw, simple additive weighting, spk"> 	
	<meta name="author" content="miminyasmin" />
    <!-- Favicon icon -->
    <link rel="" href="" type="">
    <!-- prism css -->
    <link rel="stylesheet" href="assets/css/plugins/prism-coy.css">
    <!-- vendor css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/js/plugins/datatables-bs4/css/dataTables.bootstrap4.css">
    <style>
        .alert details {
            margin-top: 10px;
        }
        .alert details summary {
            cursor: pointer;
            font-weight: bold;
        }
        .alert details pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <!-- [ navigation menu ] start -->
    <nav class="pcoded-navbar ">
        <div class="navbar-wrapper ">
            <div class="navbar-content scroll-div ">

                <div class="">
					<div class="main-menu-header">
						<img class="img-radius" src="assets/images/yasmin.png" alt="<?php echo @$_SESSION['ses_saw_nama']; ?>">
						<div class="user-details">
							<span><?php echo @$_SESSION['ses_saw_nama']; ?></span>
							<div id="more-details"><small>Tipe User : <?php echo @$tipe_user_nama; ?></small></div>
						</div>
					</div>
				</div>


                <ul class="nav pcoded-inner-navbar ">
                    <li class="nav-item pcoded-menu-caption">
                    	
                    </li>
                    <li class="nav-item <?php if($mod=="") { echo "active"; } ?>">
                        <a href="./" class="nav-link <?php if($mod=="") { echo "active"; } ?>"><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
                    </li>

                    <?php if($tipe_user == 1) :?>
                        
                        <li class="nav-item <?php if($mod=="penilaian" || $mod=="penilaian-input") { echo "active"; } ?>">
                            <a href="./?mod=penilaian" class="nav-link <?php if($mod=="penilaian" || $mod=="penilaian-input") { echo "active"; } ?>"><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Penilaian</span></a>
                        </li>
                        <li class="nav-item <?php if($mod=="wp") { echo "active"; } ?>">
                            <a href="./?mod=wp" class="nav-link <?php if($mod=="wp") { echo "active"; } ?>"><span class="pcoded-micon"><i class="feather icon-check-square"></i></span><span class="pcoded-mtext">Seleksi Calon Bansos</span></a>
                        </li>
                        <li class="nav-item <?php if($mod=="broadcast_whatsapp") { echo "active"; } ?>">
                            <a href="?mod=broadcast_whatsapp" class="nav-link">
                            <span class="pcoded-micon"><i data-feather="send" style="width: 18px; height: 18px;"></i></span><span class="pcoded-mtext">Kirim WhatsApp</span>
                            </a>
                        </li>
                        <li class="nav-item <?php if($mod=="laporan") { echo "active"; } ?>">
                            <a href="?mod=laporan" class="nav-link">
                            <span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Laporan</span>
                            </a>
                        </li>
                        <li class="nav-item pcoded-hasmenu <?php if($mod=="kriteria" || $mod=="kriteria-input" || $mod=="periode" || $mod=="periode-input") { echo "pcoded-trigger active"; } ?>">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-settings"></i></span><span class="pcoded-mtext">Pengaturan</span></a>
                            <ul class="pcoded-submenu">
                                <li class="<?php if($mod=="periode" || $mod=="periode-input") { echo "active"; } ?>"><a href="?mod=periode">Periode (Seleksi)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item <?php if($mod=="pengguna" || $mod=="pengguna-input") { echo "active"; } ?>">
                        <a href="./?mod=pengguna" class="nav-link <?php if($mod=="pengguna" || $mod=="pengguna-input") { echo "active"; } ?>"><span class="pcoded-micon"><i class="feather icon-user"></i></span><span class="pcoded-mtext">Pengguna</span></a>
                        </li>
                                      
                    <?php elseif($tipe_user == 2) : ?>
                        <li class="nav-item <?php if($mod=="laporan") { echo "active"; } ?>">
                            <a href="?mod=laporan" class="nav-link">
                            <span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Laporan</span>
                            </a>
                        </li>
                    <?php elseif($tipe_user == 3) : ?>
                        <li class="nav-item <?php if($mod=="kriteria" || $mod=="kriteria-input") { echo "active"; } ?>">
                            <a href="./?mod=kriteria" class="nav-link <?php if($mod=="kriteria" || $mod=="kriteria-input") { echo "active"; } ?>"><span class="pcoded-micon"><i class="feather icon-users"></i></span><span class="pcoded-mtext">Input Kriteria</span></a>
                        </li>
                        <li class="nav-item <?php if($mod=="alternatif" || $mod=="alternatif-input") { echo "active"; } ?>">
                            <a href="./?mod=alternatif" class="nav-link <?php if($mod=="alternatif" || $mod=="alternatif-input") { echo "active"; } ?>"><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Input Calon Bansos</span></a>
                        </li>
                    <?php endif ?>
    
                </ul>
            </div>
        </div>
    </nav>
    <!-- [ navigation menu ] end -->
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-dark">	
        <div class="m-header">
            <a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
            <a href="#!" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <img src="assets/images/logo.png" alt="" class="logo">
                <img src="assets/images/logo-icon.png" alt="" class="logo-thumb">
            </a>
            <a href="#!" class="mob-toggler">
                <i class="feather icon-more-vertical"></i>
            </a>
        </div>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <li>
                    <div class="dropdown drp-user">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="feather icon-user"></i> <?php echo @$_SESSION['ses_saw_nama']; ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right profile-notification">
                            <div class="pro-head">
                                <img class="img-radius" src="assets/images/user.png" alt="<?php echo @$_SESSION['ses_saw_nama']; ?>" style="float: left; margin-right:10px">
                                <span><?php echo @$_SESSION['ses_saw_nama']; ?><br><small><?php echo @$tipe_user_nama; ?></small></span>

                            </div>
                            <ul class="pro-body">
                                <li><a href="?mod=password" class="dropdown-item"><i class="feather icon-lock"></i> Ubah Password</a></li>
                                <li><a href="logout.php" class="dropdown-item"><i class="feather icon-log-out"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
	</header>
	<!-- [ Header ] end -->

    <!-- [ Main Content ] start -->
    <div class="pcoded-main-container">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">

                        <!-- [ Main Content ] start -->
                        <div class="row" style="margin-bottom: 65px;">
                            <?php
                            if($mod=="beranda" || $mod=="") { include "pages/home.php"; }

                            elseif($mod=="laporan" && ($tipe_user==1 || $tipe_user==2)) { include "pages/lst_ranking.php"; }
                            
                            // akses admin
                            elseif($mod=="penilaian" && $tipe_user==1) { include "pages/lst_penilaian.php"; }
                            elseif($mod=="penilaian-input" && $tipe_user==1) { include "pages/inp_penilaian.php"; }
                            elseif($mod=="pengguna" && $tipe_user==1) { include "pages/lst_pengguna.php"; }
                            elseif($mod=="pengguna-input" && $tipe_user==1) { include "pages/inp_pengguna.php"; }
                            elseif($mod=="periode" && $tipe_user==1) { include "pages/lst_periode.php"; }
                            elseif($mod=="periode-input" && $tipe_user==1) { include "pages/inp_periode.php"; }
                            elseif($mod=="wp" && $tipe_user==1) { include "pages/lst_SAW.php"; }
                            elseif($mod=="broadcast_whatsapp" && $tipe_user==1) { include "pages/broadcast_whatsapp.php"; }
                    
                            // akses ketua RT
                            elseif($mod=="kriteria" && $tipe_user==3) { include "pages/lst_kriteria.php"; }
                            elseif($mod=="kriteria-input" && $tipe_user==3) { include "pages/inp_kriteria.php"; }
                            elseif($mod=="subkriteria" && $tipe_user==3) { include "pages/lst_kriteria.php"; }
                            elseif($mod=="subkriteria-input" && $tipe_user==3) { include "pages/inp_subkriteria.php"; }

                            elseif($mod=="alternatif" && $tipe_user==3) { include "pages/lst_alternatif.php"; }
                            elseif($mod=="alternatif-input" && $tipe_user==3) { include "pages/inp_alternatif.php"; }
                            

                            elseif($mod=="password") { include "pages/inp_password.php"; }
                            ?>
                        </div>
                        <!-- [ Main Content ] end -->    

                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <div class="footer_bawah">
        Copyright &copy; <a href="" target="_blank"></a> 2025<br>
        <a href="" target="_blank">Bansos Desa Sakala-Kecamatan Sapeken-Kabupaten Sumenep</a>     
    </div>
    <!-- [ Main Content ] end -->

    <!-- Required Js -->
    <script src="assets/js/vendor-all.min.js"></script>
    <script src="assets/js/plugins/bootstrap.min.js"></script>
    <script src="assets/js/pcoded.js"></script>
    <script src="assets/js/plugins/prism.js"></script>
    <script src="assets/js/horizontal-menu.js"></script>
    <script src="assets/js/plugins/datatables/jquery.dataTables.js"></script>
    <script src="assets/js/plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
    <script>

        $(document).ready(function() {
            //Datatable
            $("#tabel_data_simple1, #tabel_data_simple2").DataTable({
                    "paging": true,
                    "lengthChange": false,
                    "searching": false,
                    "ordering": false,
                    "info": false,
                    "autoWidth": false	
            });
            
            var t = $('#tabel_data').DataTable( {	
                "oLanguage": {
                    "sSearch": "Pencarian:",
                    "sLengthMenu": "Tampilkan _MENU_ baris",
                    "sZeroRecords": "Data tidak ditemukan (kosong).",
                    "sInfo": "Baris (_START_ sampai _END_) dari total _TOTAL_ baris",
                    "sInfoEmpty": "Nol (0) Baris",
                    "sInfoFiltered": " - dari _MAX_ baris"
                },
                                    
                "columnDefs": [ {
                    "searchable": false,
                    "orderable": false,
                    "targets": 'no_sort'
                } ],
                "order": []
            } );
            
            t.on( 'order.dt search.dt', function () {
                t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                    cell.innerHTML = i+1;
                } );
            } ).draw();


            $('.openHapus').on('click',function(){
                var dataURL = $(this).attr('data-href');
                var dataTitle = $(this).attr('data-title');
                $('.modal-title').text('Hapus Data?'); 
                $('.modal-body').html('Anda yakin akan menghapus data <u><b>'+dataTitle+'</b></u> ini?'); 
                $('.modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button><a href="'+dataURL+'" class="btn btn-danger">Hapus</a>'); 
                $('#modalHapus').modal({show:true});
            }); 

            $('.openPopup').on('click',function(){
                var dataURL = $(this).attr('data-href');
                var dataTitle = $(this).attr('data-title');
                $('.modal-body').load(dataURL,function(){
                    $('.modal-title').text(dataTitle);
                    $('#modalViewData').modal({show:true});
                });
            });


        });


        (function() {
            if ($('#layout-sidenav').hasClass('sidenav-horizontal') || window.layoutHelpers.isSmallScreen()) {
                return;
            }
            try {
                window.layoutHelpers._getSetting("Rtl")
                window.layoutHelpers.setCollapsed(
                    localStorage.getItem('layoutCollapsed') === 'true',
                    false
                );
            } catch (e) {}
        })();
        $(function() {
            $('#layout-sidenav').each(function() {
                new SideNav(this, {
                    orientation: $(this).hasClass('sidenav-horizontal') ? 'horizontal' : 'vertical'
                });
            });
            $('body').on('click', '.layout-sidenav-toggle', function(e) {
                e.preventDefault();
                window.layoutHelpers.toggleCollapsed();
                if (!window.layoutHelpers.isSmallScreen()) {
                    try {
                        localStorage.setItem('layoutCollapsed', String(window.layoutHelpers.isCollapsed()));
                    } catch (e) {}
                }
            });
        });

        $(document).ready(function() {
            $("#pcoded").pcodedmenu({
                themelayout: 'horizontal',
                MenuTrigger: 'hover',
                SubMenuTrigger: 'hover',
            });
        });

    </script>
    <script src="https://unpkg.com/feather-icons"></script><script>
    feather.replace();
    </script>
</body>
</html>
<?php } ?>