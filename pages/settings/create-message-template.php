<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Create Message Template - SHC Office Automation System'; // title in <head></head> tag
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
                                  <a class="nav-link" href="../settings/message-templates.php">Message Templates</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">New Message Template</div>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>New Message Template</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
                                <form class="form" action="./../../includes/sys-admin/templates/createTemplate.php"  method="post">
							  <div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-envelope me-15"></i>Template Info</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-12">
									<div class="form-group">
									  <label  for="template_name"  class="form-label">Template Name</label>
                                      <input name="template_name" id="template_name"   name="template_name" value="<?= old('template_name') ?>"   autocomplete="off" autofocus placeholder="Enter template name" required class="form-control" />
									  <?= error('template_name') ?>
									</div>
								  </div>
								  <div class="col-md-12">
									<div class="form-group">
									  <label  for="template_text"  class="form-label">Content</label>
                                      <textarea name="template_text" id="template_text"   name="template_text"    autocomplete="off" value="<?= old('template_text') ?>"  class="form-control" placeholder="Enter content here..."></textarea>
                                      <h6 class="box-subtitle">You may enter message content with template placeholders to make the messages dynamic. It is required that these placeholders are written inside curly bracket.</h6>
                                      <h6 class="box-subtitle">Example: Dear Mr/Mrs {fullname}, Congratulations on the purchase of your new estate!</h6>
                                      <h6 class="box-subtitle">{fullname} will be replaced with the user name when the message is sent.</h6>
                                      <h6 class="box-subtitle">Notify the System Administrator after the template has been created for the message to be detected by the system.</h6>
									  <?= error('template_text') ?>
									</div>
								  </div>
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1">
								  Cancel
								</a>
								<button type="submit" class="btn btn-primary">Submit</button>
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


	</body>
</html>
