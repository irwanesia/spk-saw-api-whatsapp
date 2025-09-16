<?php 
include_once "class/library.php";
$lib=new library();
$false=@$_GET['false']; 
?>
<!DOCTYPE html>
<html>
<head>

	<title>Aplikasi SPK Metode SAW - Simple Additive Weighting - </title>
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
			<!-- Favicon icon -->
	<link rel="icon" href="" type="image/png">

	<!-- vendor css -->
	<link rel="stylesheet" href="assets/css/style.css">
</head>

<!-- [ auth-signin ] start -->
<div class="auth-wrapper">
	<div class="auth-content text-center">
		<div class="card borderless">
			<div class="row align-items-center ">
				<div class="col-md-12">
					<div class="card-body">
						<h4 class="mb-3 f-w-400"><a href="" target="_blank">SPK Metode SAW<br><small>Bansos Desa Sakala</small></a></h4>
						<hr>
						<p class="login-box-msg">
							Masukkan username dan password Anda
							<?php if($false!="") { ?><br><span style="font-size:12px; padding:3px 7px; background-color:#FFF; color:#FF3C3C; font-stretch:ultra-condensed; border-radius: 2px;">Username atau password tidak sesuai</span><?php } ?>
						</p>
						<form action="login_periksa.php" method="post" enctype="multipart/form-data" data-toggle="validator">
							<div class="form-group mb-3">
								<input type="text" name="username" class="form-control" id="Username" placeholder="Username" value="">
							</div>
							<div class="form-group mb-4">
								<input type="password" name="password" class="form-control" id="Password" placeholder="Password" value="">
							</div>
							<button type="submit" class="btn btn-block btn-primary mb-4">Login</button>
						</form>
						<hr>
						</a><br>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- [ auth-signin ] end -->

<!-- Required Js -->
<script src="assets/js/vendor-all.min.js"></script>
<script src="assets/js/plugins/bootstrap.min.js"></script>

<script src="assets/js/pcoded.min.js"></script>



</body>

</html>
