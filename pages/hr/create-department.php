<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/hr/staff/setStaffFormData.php'; // set staff data
$title = 'Create Department - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link" href="./../dashboards/admin_dashboard.php">Dashboard</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="./../hr/departments.php">Departments</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Create Department</div>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>Create Department</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box" x-data="createstaff">
                                <form class="form"  action="../../includes/sys-admin/hr/staff/createStaff.php" method="post">
							  <div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-user me-15"></i>Department Info</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-12 mb-4">
									<div class="form-group">
									  <label  for="dept_name"  class="form-label">Department Name <span class="text-danger">*</span></label>
									  <input type="text"  id="dept_name" name="name"  value="<?= old('name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="First Name">
									  <?= error('dept_name') ?>
									</div>
								  </div>
								  <h4 class="box-title text-info mb-0">Positions</h4>
								  <hr class="my-15">
								  <div class="col-md-12">
									<!-- <div class="row">
										<div class="col-md-5 form-group">
											<label  for="dept_name"  class="form-label">Department Name <span class="text-danger">*</span></label>
											<input type="text"  id="dept_name" name="name"  value="<?= old('name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="First Name">
											<?= error('dept_name') ?>
										</div>
										<div class="col-md-5 form-group">
											<label  for="dept_name"  class="form-label">Department Name <span class="text-danger">*</span></label>
											<input type="text"  id="dept_name" name="name"  value="<?= old('name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="First Name">
											<?= error('dept_name') ?>
										</div>
										<div class="col-md-2 form-group">
													
														<button  class="w-100 btn btn-danger-light btn-sm mt-4" title="Delete" role="button">
															<i class="fa fa-trash-o"></i>
														</button>
										</div>
									</div> -->
									<div class="table-responsive">
										  <table  class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Positions</th>
													<th> ID</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												
													<tr>
													<td>
													
													</td>
													<td></td>
													<td>
														<a href="" class="btn btn-primary btn-sm">View</a>
													</td>
												</tr>
											  
											</tbody>
										  </table>
										</div>
								  </div>

								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1">
								  Cancel
								</a>
								<input type="submit" class="btn btn-primary" :disabled="errorMessage.length > 0 || hasError" value="Submit" />
							</div>
						</form>
								</div>
						<!-- /.box -->
							</div>
						</div>
					</section>
					<!-- /.content -->
				  </div>
			</div>
		  	<!-- /.content-wrapper -->
		<?php include '../../layouts/admin/footer.php' ?>
		  
		  	<!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
		  	<div class="control-sidebar-bg"></div>
		</div>
	
	  <!-- /.modal -->
		
		<!-- Page Content overlay -->
	    <?php include '../../layouts/admin/scripts-new.php' ?>
		<script src="./../../resources/js/choices.min.js"></script>
		<script src="../../resources/js/int-tel-input.min.js"></script>
        <script src="../../resources/js/components/createstaff.js"></script>
		
	</body>
</html>
