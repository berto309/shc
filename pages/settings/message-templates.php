<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/templates/getMessageTemplate.php'; // get message templates
$title = 'Message Templates - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link" href="javascript:void(0)">Dashboard</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link">Settings</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Message Templates</div>
								  </li>
								</ul>
							</div>
								
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>Message Templates</b>
									</span>
								  </h4>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
								<div class="box-header with-border">
									  <a class="btn btn-primary btn-md btn-bold col-2 float-end" href="../settings/create-message-template.php">
									   Create  Template
									  </a>
									</div>
									<!-- /.box-header -->
									<div class="box-body">
										<div class="table-responsive">
										  <table id="example1"  class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Template Name</th>
													<th>Content</th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($msgTemplates as $template):?>
												<tr>
													<td><?=$template['template_name'];?></td>
													<td><?=$template['template_text'];?></td>
													<td>
														<a title="Edit" href="edit-message-template.php?id=<?=$template['id'];?>" class="btn btn-warning-light btn-sm">
															<i class="fa fa-pencil"></i>
														</a>									
														<button title="Delete" id="temp<?= $template['id'] ?>" onclick="delTemp(<?=$template['id']?>)" data-id="<?= $template['id'] ?>" data-name="<?= $template['template_name'] ?>" data-bs-toggle="modal" data-bs-target=".deltemp" class="btn btn-danger-light btn-sm">
															<i class="fa fa-trash-o"></i>
														</button>									
													</td>
												</tr>
												<?php endforeach;?>
											</tbody>
											
										  </table>
										 
										  
										  <div class="modal fade deltemp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg">
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
														<form class="form" method="post" id="tempform" action="">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-trash-o me-15"></i> <b>Delete template - <span id="temp_name"></span></b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<p>This action can't be reverted.</p>
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right">
																<a type="button" class="btn btn-secondary-light me-1" data-bs-dismiss="modal" aria-label="Close">
																Close
																</a>
																<input type="submit" class="btn btn-danger" value="Yes, Delete" />
															</div>  
														</form>
													</div>
												</div>
											
											</div>
											<!-- /.modal-dialog -->
										</div>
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
		  	<!-- /.content-wrapper -->
			<?php include '../../layouts/admin/footer.php' ?>
		  
		  	<!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
		  	<div class="control-sidebar-bg"></div>
		</div>
		<!-- ./wrapper -->
			


	  <!-- /.modal -->
		
		<!-- Page Content overlay -->
		
		<!-- Vendor JS -->
		<?php include '../../layouts/admin/scripts-new.php' ?>
		<script>
				
				function delTemp(id) {
					let element = '#temp' + id
					let item = document.querySelector(element);  
					document.querySelector('#temp_name').innerHTML = item.dataset.name; 
					document.querySelector('#tempform').setAttribute('action', '../../includes/sys-admin/templates/deleteMessageTemplate.php?id=' + item.dataset.id);
				}

		</script>
	</body>
</html>