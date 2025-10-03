<?php
include '../../includes/links/session.php'; // Includes Login Script
$title = '500 Server Error - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">		  
	<?php include '../../layouts/admin/head-new.php'; // sidebar content?>
<body class="hold-transition theme-primary bg-img" style="background-image: url(../images/auth-bg/bg-4.jpg)">
	
	<section class="error-page h-p100">
		<div class="container h-p100">
		  <div class="row h-p100 align-items-center justify-content-center text-center">
			  <div class="col-lg-7 col-md-10 col-12">
				  <div class="rounded10 p-50">
					  <img src="../images/auth-bg/404.jpg" class="max-w-200" alt="" />
					  <h1>Server Error !</h1>
					  <h3>Oops! Something went wrong. Please contact system administrator.</h3>
					  <div class="my-30"><a href="../dashboards/admin_dashboard.php" class="btn btn-danger">Back to dashboard</a></div>				  
				  </div>
			  </div>				
		  </div>
		</div>
	</section>


	<!-- Vendor JS -->
	<script src="js/vendors.min.js"></script>
	<script src="js/pages/chat-popup.js"></script>
    <script src="../assets/icons/feather-icons/feather.min.js"></script>	


</body>
</html>
