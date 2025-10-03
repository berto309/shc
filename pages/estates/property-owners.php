<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/getEstateOwners.php'; // get estate owners
$title = 'Property Owners - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link">Estates Management</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Property Owners</div>
								  </li>
								</ul>
							</div>
								
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>All Property Owners</b>
									</span>
								  </h4>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
									
									<!-- /.box-header -->
									<div class="box-body">
										<div class="table-responsive">
										  <table id="owners" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Owner(Fullname)</th>
													<th>Wallet (GHS)</th>
													<th>Owner(Contact)</th>
													<th>Country</th>
													<th>Notification(Mode)</th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($owners as $display_owner):?>
												<tr>
													<td><?= $display_owner['owner_title'] ?> <?=$display_owner['first_name'];?> <?=$display_owner['other_names'];?> <?=$display_owner['last_name'];?></td>
													<td><?=roundOff($display_owner['owner_wallet']);?></td>
													<td><?=$display_owner['phone'];?></td>
													<td><?=$display_owner['country'];?></td>
													<td>
														<?php if($display_owner['notify_via'] === SMS): ?>
														  <span class="badge badge-success"><?= $display_owner['notify_via'] ?></span>
														<?php elseif($display_owner['notify_via'] === EMAIL): ?>
														  <span class="badge badge-danger"><?= $display_owner['notify_via'] ?></span>
														<?php else: ?>
														  <span class="badge badge-secondary"><?= $display_owner['notify_via'] ?></span>
													    <?php endif ?>
													</td>
													<!-- <td>2008/11/13</td> -->
													<td>
														<?php if(can(VIEW_PROPERTY_OWNER)): ?>
														<a title="View" href="owner.php?id=<?=$display_owner['id'];?>" class="btn btn-primary-light btn-sm">
															<i class="fa fa-eye"></i>
														</a>
														<?php endif ?>
														<a href="" role="button" title="Send Message" onclick="sendMessage('<?= $display_owner['id'] ?>')" id="edit<?= $display_owner['id'] ?>"  data-name="<?= $display_owner['owner_title'] . ' ' . $display_owner['first_name'] . ' ' . $display_owner['last_name'] .  ' ' . $display_owner['other_names'] ?>"  data-notify_via="<?= $display_owner['notify_via'] ?>" data-id="<?= $display_owner['id'] ?>" data-email="<?= $display_owner['email'] ?>" data-phone="<?= $display_owner['phone'] ?>" class="btn btn-success-light btn-sm" data-bs-toggle="modal" data-bs-target=".visa_type_input">
															<i class="fa fa-envelope"></i>
														</a>
														<?php if(can(DELETE_PROPERTY_OWNER)): ?>
															<a href="" title="Delete" role="button" onclick="deleteOwner('<?= $display_owner['id'] ?>')"  id="del<?= $display_owner['id'] ?>" data-id="<?= $display_owner['id'] ?>" data-name="<?= $display_owner['owner_title'] . ' ' . $display_owner['first_name'] . ' ' . $display_owner['last_name'] .  ' ' . $display_owner['other_names'] ?>" class="btn btn-danger-light btn-sm" data-bs-toggle="modal" data-bs-target=".delowner">
																<i class="fa fa-trash-o"></i>
															</a>
														<?php endif ?>
													</td>
												</tr>
												<?php endforeach;?>
											</tbody>
											
										  </table>
										  
										  <div class="modal fade visa_type_input" id="sendmsg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg">
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
														<form class="form" id="msgform" method="post" action="">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-envelope me-15"></i> <b>Send Message Now</b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<div class="col-md-12">
																	<div class="form-group">
																	<label class="form-label">Client</label>
																	<p class="text-lg font-weight-bold" id="owner_name" ></p>
																	</div>
																</div>
																<div class="col-md-6">
																	<div class="form-group">
																	<label class="form-label">To</label>
																	<p class="text-lg font-weight-bold" id="notify_value"></p>
																	</div>
																</div>
																<div class="col-md-6">
																	<div class="form-group">
																	<label class="form-label">Notify via</label>
																	<p class="text-lg font-weight-bold" id="notify_via"></p>
																	</div>
																</div>
																<div class="form-group col-md-12">
																<label class="form-label">Message</label>
																<textarea rows="4" class="form-control" maxlength="60" name="message" autocomplete="off" required placeholder="Enter message here. Message should have a maximum of 60 characters."><?= old('message') ?></textarea>
																<?= createModalError('message') ?>	
															</div>
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right">
																<a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal" aria-label="Close">
																Close
																</a>
																<button type="submit" class="btn btn-primary">Send Message</button>
															</div>  
														</form>
													</div>
												</div>
											
											</div>
											<!-- /.modal-dialog -->
										</div>
										  
										  <div class="modal fade delowner" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg">
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
														<form class="form" id="ownerform" method="post" action="">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-trash-o me-15"></i> <b>Delete <span id="delowner_name"></span></b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<p>Deleting property owner will also delete estate properties associated to this estate owner. This action can't be reverted.</p>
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
        $(document).ready(function() {
            $('#owners').DataTable({
              "ordering": false
            });
        });
    </script>

		<script>



		function sendMessage(id){
			let element = '#edit' + id
			let item = document.querySelector(element);  
			
			let owner = document.querySelector('#owner_name')
			let notifyValue = document.querySelector('#notify_value')
			let notifyVia = document.querySelector('#notify_via')
			
			owner.innerHTML = item.dataset.name
			notifyVia.innerHTML = item.dataset.notify_via

			if(notifyVia.innerHTML === '<?= SMS ?>') {
                notifyValue.innerHTML = item.dataset.phone
            } else if(notifyVia.innerHTML === '<?= EMAIL ?>') {
                notifyValue.innerHTML = item.dataset.email
            } else {
               notifyValue.innerHTML = '<?= BOTH ?>'
            }
		    
			document.querySelector('#msgform').setAttribute('action', '../../includes/sys-admin/estate/sendEstateOwnerAMessage.php?id=' + item.dataset.id);
		}


		function deleteOwner(id) {
			let element = '#del' + id
			let item = document.querySelector(element);  
			document.querySelector('#delowner_name').innerHTML = item.dataset.name; 

			document.querySelector('#ownerform').setAttribute('action', '../../includes/sys-admin/estate/deleteEstateOwner.php?id=' + item.dataset.id);
		}


</script>
		
	</body>
</html>