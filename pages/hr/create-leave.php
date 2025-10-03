<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/hr/staff/getDepartments.php';  // get all departments
$title = 'Create Leave - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link" href="">Staff Management</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="./../hr/leave-system.php">Leave System</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="./../hr/create-leave.php">Create Leave</a>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>Create Leave</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
                                <form class="form"  action="./../../includes/sys-admin/estate/createEstateOwner.php" method="post">
							<div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-user me-15"></i>Owner Personal Info</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="first_name"  class="form-label">First Name <span class="text-danger">*</span></label>
									  <input type="text"  id="first_name" name="first_name"  value="<?= old('first_name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="First Name">
									  <?= error('first_name') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="last_name"  class="form-label">Last Name <span class="text-danger">*</span></label>
									  <input type="text"  id="last_name" name="last_name"  value="<?= old('last_name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Last Name">
									  <?= error('last_name') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="other_names"  class="form-label">Other Names</label>
									  <input type="text"  id="other_names" name="other_names"  value="<?= old('other_names') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Other Names">
									  <?= error('other_names') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="email"  class="form-label">E-mail <span class="text-danger">*</span></label>
									  <input type="text" type="email" id="email" name="email"  value="<?= old('email') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="E-mail">
									  <?= error('email') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="phone"  class="form-label">Phone <span class="text-danger">*</span></label>
									  <input type="tel" type="phone" id="phone" name="phone"  value="<?= old('phone') ?>" required  autofocus autocomplete="off" class="form-control">
									  <?= error('phone') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="notify_via"  class="form-label">Notify user via <span class="text-danger">*</span></label>
									  <select id="notify_via" name="notify_via" value="<?= old('notify_via') ?>" class="selectpicker form-control" required>
										<option value="">Select</option>
									  	<option value="E-mail">E-mail</option>
									  	<option value="SMS">SMS</option>
										<option value="Both">Both SMS and E-mail</option>
									 </select>
									  <?= error('notify_via') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="ghana_post"  class="form-label">Ghana Post <span class="text-danger">*</span></label>
									  <input type="tel" type="ghana_post" id="ghana_post" name="ghana_post"  value="<?= old('ghana_post') ?>" required  autofocus autocomplete="off" class="form-control">
									  <?= error('ghana_post') ?>
									</div>
								  </div>		  
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="address"  class="form-label">Address <span class="text-danger">*</span></label>
									  <input type="tel" type="address" id="address" name="address"  value="<?= old('address') ?>" required  autofocus autocomplete="off" class="form-control">
									  <?= error('address') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="country"  class="form-label">Select Nationality Country <span class="text-danger">*</span></label>
									  <select id="country" name="country" value="<?= old('country') ?>" class="selectpicker form-control" required>
											<option value="">Select</option>  
											<option value="United States of America">United States</option>
											<option value="Canada">Canada</option>
											<option value="France">France</option>
											<option value="Germany">Germany</option>
											<option value="Ghana">Ghana</option>
									 </select>
									  <?= error('country') ?>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="id_type"  class="form-label">ID Type <span class="text-danger">*</span></label>
									  <select id="country" name="country" value="<?= old('country') ?>" class="selectpicker form-control" required>
											<option value="">Select</option>  
											<option value="">Select</option>
											<option value="Ghana Card">Ghana Card</option>
											<option value="Passport">Passport</option>
									 </select>
									  <?= error('id_type') ?>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="id_number"  class="form-label">ID Number <span class="text-danger">*</span></label>
									  <input type="tel" type="id_number" id="id_number" name="id_number"  value="<?= old('id_number') ?>" required  autofocus autocomplete="off" class="form-control">
									  <?= error('id_number') ?>
									</div>
								  </div>
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<button type="button" class="btn btn-warning me-1">
								  <i class="ti-trash"></i> Cancel
								</button>
								<button type="submit" class="btn btn-primary">
								  <i class="ti-save-alt"></i> Save
								</button>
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
		<!-- ./wrapper -->
			
		<div id="chat-box-body">
			<div id="chat-circle" class="waves-effect waves-circle btn btn-circle btn-lg btn-warning l-h-70">
				<div id="chat-overlay"></div>
				<span class="icon-Group-chat fs-30"><span class="path1"></span><span class="path2"></span></span>
			</div>

			<div class="chat-box">
				<div class="chat-box-header p-15 d-flex justify-content-between align-items-center">
					<div class="btn-group">
					  <button class="waves-effect waves-circle btn btn-circle btn-primary-light h-40 w-40 rounded-circle l-h-45" type="button" data-bs-toggle="dropdown">
						  <span class="icon-Add-user fs-22"><span class="path1"></span><span class="path2"></span></span>
					  </button>
					  <div class="dropdown-menu min-w-200">
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Color me-15"></span>
							New Group</a>
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Clipboard me-15"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
							Contacts</a>
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Group me-15"><span class="path1"></span><span class="path2"></span></span>
							Groups</a>
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Active-call me-15"><span class="path1"></span><span class="path2"></span></span>
							Calls</a>
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Settings1 me-15"><span class="path1"></span><span class="path2"></span></span>
							Settings</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Question-circle me-15"><span class="path1"></span><span class="path2"></span></span>
							Help</a>
						<a class="dropdown-item fs-16" href="#">
							<span class="icon-Notifications me-15"><span class="path1"></span><span class="path2"></span></span> 
							Privacy</a>
					  </div>
					</div>
					<div class="text-center flex-grow-1">
						<div class="text-dark fs-18">Mayra Sibley</div>
						<div>
							<span class="badge badge-sm badge-dot badge-primary"></span>
							<span class="text-muted fs-12">Active</span>
						</div>
					</div>
					<div class="chat-box-toggle">
						<a id="chat-box-toggle" class="waves-effect waves-circle btn btn-circle btn-danger-light h-40 w-40 rounded-circle l-h-45" href="#">
						  <span class="icon-Close fs-22"><span class="path1"></span><span class="path2"></span></span>
						</a>                    
					</div>
				</div>
				<div class="chat-box-body">
					<div class="chat-box-overlay">   
					</div>
					<div class="chat-logs">
						<div class="chat-msg user">
							<div class="d-flex align-items-center">
								<span class="msg-avatar">
									<img src="../../resources/images/avatar/2.jpg" class="avatar avatar-lg">
								</span>
								<div class="mx-10">
									<a href="#" class="text-dark hover-primary fw-bold">Mayra Sibley</a>
									<p class="text-muted fs-12 mb-0">2 Hours</p>
								</div>
							</div>
							<div class="cm-msg-text">
								Hi there, I'm Jesse and you?
							</div>
						</div>
						<div class="chat-msg self">
							<div class="d-flex align-items-center justify-content-end">
								<div class="mx-10">
									<a href="#" class="text-dark hover-primary fw-bold">You</a>
									<p class="text-muted fs-12 mb-0">3 minutes</p>
								</div>
								<span class="msg-avatar">
									<img src="../../resources/images/avatar/3.jpg" class="avatar avatar-lg">
								</span>
							</div>
							<div class="cm-msg-text">
							   My name is Anne Clarc.         
							</div>        
						</div>
						<div class="chat-msg user">
							<div class="d-flex align-items-center">
								<span class="msg-avatar">
									<img src="../../resources/images/avatar/2.jpg" class="avatar avatar-lg">
								</span>
								<div class="mx-10">
									<a href="#" class="text-dark hover-primary fw-bold">Mayra Sibley</a>
									<p class="text-muted fs-12 mb-0">40 seconds</p>
								</div>
							</div>
							<div class="cm-msg-text">
								Nice to meet you Anne.<br>How can i help you?
							</div>
						</div>
					</div><!--chat-log -->
				</div>
				<div class="chat-input">      
					<form>
						<input type="text" id="chat-input" placeholder="Send a message..."/>
						<button type="submit" class="chat-submit" id="chat-submit">
							<span class="icon-Send fs-22"></span>
						</button>
					</form>      
				</div>
			</div>
		</div>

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
								<h4 class="box-title text-info mb-0">
									<i class="ti-file me-15"></i> <b>NEW VISA TYPE</b>
								</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-12">
									<div class="form-group">
									  <label class="form-label">Visa Type Name</label>
									  <input type="text" class="form-control" name="visa_type_name" id="visa_type_name" placeholder="Visa Type Name">
									</div>
								  </div>
								</div>

								<div class="row">
								  <div class="col-md-6">
									<div class="form-group">
									  <label class="form-label">Citizenship (Country)</label>
									  <select class="form-select" name="country_cit_id" id="country_cit_id">
										<option>Interested in</option>
									  </select>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label class="form-label">Destination (Country)</label>
									  <select class="form-select" name="country_des_id" id="country_des_id">
										<option>Ghana</option>
									  </select>
									</div>
								  </div>
								</div>

								<div class="row">
								  <div class="col-md-6">
									<div class="form-group">
									  <label class="form-label">Cost($)</label>
									  <input type="number" name="visa_type_cost" id="visa_type_cost" class="form-control" placeholder="0.00">
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label class="form-label">Status</label>
									  <input type="text" class="form-control" value="Active" readonly>
									</div>
								  </div>
								</div>
								<!-- <h4 class="box-title text-info mb-0 mt-20"><i class="ti-save me-15"></i> Requirements</h4>
								<hr class="my-15"> -->
								<!-- <div class="form-group">
								  <label class="form-label">Visa Type Cost($)</label>
								  <input type="text" class="form-control" placeholder="Company Name">
								</div> -->
								<div class="form-group">
								  <label class="form-label">Visa Type Descriptioin</label>
								  <textarea rows="5" name="visa_type_description" id="visa_type_description" class="form-control" placeholder="Enter requirement for the visa type...."></textarea>
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal" aria-label="Close">
								  Cancel
								</a>
								<button type="submit" class="btn btn-info-light">
								  <i class="ti-save-alt"></i> Submit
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
	   <?php include '../../layouts/admin/scripts-new.php' ?>
		
	</body>
</html>
