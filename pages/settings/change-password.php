<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Change Password - SHC Office Automation System'; // title in <head></head> tag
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
					<section class="content" x-data="password">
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
									<div class="nav-link">Change password</div>
								  </li>
								</ul>
							</div>
						

							<div class="col-12">
							

								<div class="col-xl-12 col-12">
									<div class="box box-body">
									<h4>
										<span class="text-uppercase">
											<b>Change Password</b>
										</span>
									</h6>
									</div>
							</div>

							<div class="col-12">
								<div class="box">
                                <form class="form"  action="./../../includes/sys-admin/profile/changePassword.php"  method="post">
							  <div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-key me-15"></i>Update Password</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-8">
									<div class="form-group">
									  <label  for="current_password"  class="form-label">Current Password <span class="text-danger">*</span></label>
									  <div class="input-group mb-3">
									  <input  :type="hidePassword ? 'password' : 'text'"   id="current_password" name="current_password"  value="<?= old('current_password') ?>" required  class="form-control" placeholder="Enter current password">
									  <span x-show="hidePassword" class="input-group-text" title="Click to Show password" style="cursor: pointer;" @click="hidePassword = !hidePassword"><i class="ti-lock"></i></span> 
									  <span x-show="!hidePassword" class="input-group-text" title="Click to Hide password" style="cursor: pointer;" @click="hidePassword = !hidePassword"><i class="ti-unlock"></i></span> 
									  </div>
									  <?= error('current_password') ?>
									</div>
								  </div>
								  <div class="col-md-8">
									<div class="form-group">
									  <label  for="password"  class="form-label">New Password <span class="text-danger">*</span></label>
                                      <div class="input-group mb-3">
                                      <input :type="hideNewPassword ? 'password' : 'text'"  id="password" name="password"  value="<?= old('password') ?>" required x-model="password" class="form-control"  placeholder="Enter new password" />
									  <span x-show="hideNewPassword" class="input-group-text" title="Click to Show password" style="cursor: pointer;" @click="hideNewPassword = !hideNewPassword"><i class="ti-lock"></i></span> 
									  <span x-show="!hideNewPassword" class="input-group-text" title="Click to Hide password" style="cursor: pointer;" @click="hideNewPassword = !hideNewPassword"><i class="ti-unlock"></i></span> 
                                      </div>
									  <?= error('password') ?>
									</div>
								  </div>
								  <div class="col-md-8">
									<div class="form-group">
									  <label  for="password_confirmation"  class="form-label">Confirm Password <span class="text-danger">*</span></label>
									  <div class="input-group mb-3">
                                      <input :type="hideConfirmPassword ? 'password' : 'text'"  id="password_confirmation" name="password_confirmation"  value="<?= old('password_confirmation') ?>" x-model="confirm_password" required  class="form-control" placeholder="Confirm password" />
									  <span x-show="hideConfirmPassword" class="input-group-text" title="Click to Show password"  style="cursor: pointer;" @click="hideConfirmPassword = !hideConfirmPassword"><i class="ti-lock"></i></span> 
									  <span x-show="!hideConfirmPassword" class="input-group-text" title="Click to Hide password"  style="cursor: pointer;" @click="hideConfirmPassword = !hideConfirmPassword"><i class="ti-unlock"></i></span> 
                                      </div>
									  <?= error('password_confirmation') ?>
									  <p class="text-danger" x-show="hasError">New password and confirm password do not match.</p>
									</div>
								  </div>
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1">
								  Cancel
								</a>
								<button type="submit" class="btn btn-primary" :class="{ 'opacity-50': hasError }" :disabled="hasError">
                                    Submit
                                </button>
							</div>
						</form>
						<!-- /.box -->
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
		<!-- ./wrapper -->
			
	
	  <!-- /.modal -->
		
		<!-- Page Content overlay -->
		
		<!-- Vendor JS -->
		<?php include('../../layouts/admin/scripts-new.php') ?>
		<script src="./../../resources/js/components/password.js"></script>
		
	</body>
</html>