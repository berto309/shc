<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/settings/otps/getOtps.php'; // get all otps
$title = 'OTPs Generated - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">		  
	<?php include '../../layouts/admin/head-new.php'; // sidebar content?>
	
	<body class="hold-transition light-skin sidebar-mini theme-primary fixed">
		
		<div class="wrapper">
		  	<div id="loader"></div>
		  	<?php include '../../layouts/admin/header.php'; // sidebar content?>
		  	<?php include '../../layouts/admin/sidebar-new.php'; // sidebar content?>

		  	<!-- Content Wrapper. Contains page content -->
			<div class="content-wrapper">
				  <div class="container-full">
					<!-- Main content -->
					<section class="content">
						<div class="row">

							<div class="d-none d-sm-inline-block col-6">
								<a href="javascript:history.go(-1)" class="btn btn-md btn-primary-light col-2 mb-2">
									Return <i class="fa fa-arrow-left"></i> 
								</a>
							</div>

							<div class="pull-right d-none d-sm-inline-block col-6">
								<ul class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
								  <li class="nav-item">
									<a class="nav-link" href="../dashboards/admin_dashboard.php">Dashboard</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link">Settings</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link">OTPs Generated</a>
								  </li>
								</ul>
							</div>
								
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>All OTPs Generated</b>
									</span>
								  </h4>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
									<div class="box-header with-border">
									  <!-- <h4 class="box-title">Visa Applications</h4> -->
									</div>
									<!-- /.box-header -->
									<div class="box-body">
										<div class="table-responsive">
										  <table id="otps" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Date Generated</th>
													<th>Time Generated</th>
													<th>Expiry Time</th>
													<th>Code</th>
													<th>Status</th>
													<th>Account No</th>
													<th>Bill No</th>
													<th>Bill Type</th>
													<th>User name</th>
													<th>Channel</th>
												</tr>
											</thead>
											<tbody id="table-body">
												<?php foreach ($OtpsQuery as $display_otp):?>
												<tr>
													<td><?= date('d-M-Y', strtotime($display_otp['created_at']))?></td>
													<td><?= (new Date($display_otp['created_at']))->format('H:i:s');?></td>
													<td><?= (new Date($display_otp['expires_at']))->format('H:i:s');?></td>
													<td>
														<div class="d-flex gap-2">
														<span id="code<?= $display_otp['id'] ?>" class="btn btn-primary-light"><?= $display_otp['code'];?></span>
														</div>
													</td>
													<td>
													<span class="badge <?php if ($display_otp['otp_status'] === ACTIVE) {
															// code...
															echo "badge-info";
														} elseif ($display_otp['otp_status'] === USED) {
															// code...
															echo "badge-success";
														} elseif ($display_otp['otp_status'] === EXPIRED) {
															// code...
															echo "badge-danger";
														} else{
															echo "badge-warning";
														}
														 ?>"><?= $display_otp['otp_status'] ?></span>
													</td>
													<td><?= $display_otp['account_no'];?></td>
													<td><?= $display_otp['billnumber'];?></td>
													<td><?= $display_otp['bill_type'];?></td>
													<td><?= $display_otp['user_name'];?></td>
													<td><?= $display_otp['channel'];?></td>
												</tr>
                            					<?php endforeach ?>
											</tbody>
											<!-- <tfoot>
												<tr>
													<th>Applicant Name</th>
													<th>Country(Citizenship)</th>
													<th>Visa Type</th>
													<th>Status Of Application</th>
													<th>Application date</th>
													<th>Action</th>
												</tr>
											</tfoot> -->
										  </table>
										</div>
									</div>
									<!-- /.box-body -->
								</div>
								<!-- /.box -->
							</div>
						</div>
					</section>
					<!-- /.content -->
				  </div>
			</div>

            <?php include '../../layouts/admin/footer.php'; ?>
		  
		  	<!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
		  	<div class="control-sidebar-bg"></div>
		</div>
		<!-- ./wrapper -->
			
		

		<div class="modal fade visa_type_input" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
			<div class="modal-dialog modal-lg">
				<div class="modal-content"  style="border-radius: 10px;">
					<div class="modal-header">
						<h4 class="modal-title" id="myLargeModalLabel"></h4>
						<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
					</div>
					<div class="modal-body">
						<form class="form">
							<div class="box-body">
								<h4 class="box-title text-dark text-uppercase mb-0">
									<i class="fa fa-envelope me-15"></i> <b>Send Message Now</b>
								</h4>
								<hr class="my-15">

								<div class="row">
								  <div class="col-md-6">
									<div class="form-group">
									  <label class="form-label">Year</label>
									  <select class="form-select" name="year" id="year">
										<option>Interested in</option>
									  </select>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label class="form-label">Bill Type</label>
									  <select class="form-select" name="Bill Type" id="Bill Type">
										<option>Ghana</option>
									  </select>
									</div>
								  </div>
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer pull-right">
								<a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal" aria-label="Close">
								  Close
								</a>
								<button type="submit" class="btn btn-primary">
								  <i class="fa fa-envelope"></i> Send SMS
								</button>
							</div>  
						</form>
					</div>
				</div>
				<!-- /.modal-content -->
			</div>
			<!-- /.modal-dialog -->
		</div>
	  <!-- /.modal -->
		
		<!-- Page Content overlay -->
		
		<!-- Vendor JS -->
        <?php include '../../layouts/admin/scripts-new.php' ?>
		<script>
			 $(document).ready(function() {
				$.fn.dataTable.moment('DD-MM-YYYY');  
            $('#otps').DataTable({
                "order": [
                    [0, "desc"]
                ]
            });
        });
		</script>
        <script>

		function copyCode(id) {
			let textToCopy = document.querySelector(`#code${id}`)
			textToCopy.select()
			// let copied = document.querySelector(`#copied${id}`)
			// let notCopied = document.querySelector(`#notcopied${id}`)
			
			// console.log(textToCopy.sele)
			document.execCommand('copy')
			document.getSelection().removeAllRanges()
			// navigator?.clipboard?.writeText('textToCopy').then(function() {
			// 	alert('success')
			// })
			// .catch(function() {
			// 	alert('fail')
			// })
			// .then(function(){
			// 	copied.classList.add('d-none')
			// 	notCopied.classList.add('d-block')
			// 	setTimeout(function(){
			// 		copied.classList.add('d-block')
			// 		notCopied.classList.add('d-none')
			// 	}, 2000)
			// })
		}

       
    </script>
	</body>
</html>