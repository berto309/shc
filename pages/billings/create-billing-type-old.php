<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create Billing Type - SHC Office Automation System'; // title in <head></head> tag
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
									<div class="nav-link">Settings</div>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Create Billing Type</div>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>Create Billing Type</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
                                <form class="form"  action="./../../includes/sys-admin/billings/bill-types/createBillType.php" method="post">
							  <div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-file me-15"></i>Bill Type Info</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="name"  class="form-label">Bill Type name<span class="text-danger">*</span></label>
									  <input type="text"  id="name" name="name"  value="<?= old('name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Enter Bill type  Name">
									  <?= error('name') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="code"  class="form-label">Code <span class="text-danger">*</span></label>
									  <input type="text"  id="code" name="code"  value="<?= old('code') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Enter Code">
									  <?= error('code') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="glcode"  class="form-label">GL Code <span class="text-danger">*</span></label>
									  <input type="text"  id="glcode" name="glcode"  value="<?= old('glcode') ?>"  required autofocus autocomplete="off" class="form-control" placeholder="Enter GL code">
									  <?= error('glcode') ?>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="fee"  class="form-label">Fee (GHS) <span class="text-danger">*</span></label>
									  <input type="number" type="text" id="fee" name="fee"  value="<?= old('fee') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Enter fee">
									  <?= error('fee') ?>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="frequency"  class="form-label">Frequency <span class="text-danger">*</span></label>
									  <select id="frequency" name="frequency" value="<?= old('frequency') ?>" class="selectpicker form-control" required>
										<option value="">Select</option>
										<option value="Non Recurring">Non Recurring</option>
										<option value="Recurring">Recurring</option>
									 </select>
									  <?= error('frequency') ?>
									</div>
								  </div>		  
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="unit_of_measure"  class="form-label">Unit of Measure <span class="text-danger">*</span></label>
									  <select id="unit_of_measure" name="unit_of_measure" value="<?= old('unit_of_measure') ?>" class="selectpicker form-control" required>
										<option value="">Select</option>
									  	<option value="Onetime">Onetime</option>
									  	<option value="Per Annum">Per Annum</option>
									 </select>
									  <?= error('unit_of_measure') ?>
									</div>
								  </div>		  
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="default_of_measure"  class="form-label">Default Amount (GHS) <span class="text-danger">*</span></label>
									  <input type="number" type="text" id="default_of_measure" name="default_amount"  value="<?= old('default_of_measure') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Enter default amount">
									  <?= error('default_of_measure') ?>
									</div>
								  </div>
								 
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1">
								  Cancel
								</a>
								<input type="submit" class="btn btn-primary"  value="Submit" />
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
        <script src="../../resources/js/components/newowner.js"></script>
		
	</body>
</html>
