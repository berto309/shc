<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/estate-codes/getEstateLocations.php'; // get estate locations
require_once '../../includes/sys-admin/regions/getRegions.php'; // get regions
$title = 'Estate Locations - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link">Settings</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Estate Locations</div>
								  </li>
								</ul>
							 </div>
								
							 <div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>Estate Locations</b>
									</span>
								  </h4>
								</div>
							 </div>

							<div class="col-12">
								<div class="box">
									<div class="box-header with-border">
									 
									  <butto data-bs-toggle="modal" id="locbtn" data-bs-target=".newestate" type="button" class="btn btn-primary btn-md btn-bold col-2 float-end">
									   Create  Location
									  </butto>
									</div>
									<!-- /.box-header -->
									<div class="box-body">
										
										<div class="table-responsive">
										  <table id="example1"  class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Estate Name</th>
													<th>Estate Code </th>
													<th>Region </th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($estateLocations as $estLoc):?>
												<tr>
                                                    <td><?= $estLoc['name'] ?></td>
													<td><?= $estLoc['code'] ?></td>
													<td><?= $estLoc['region'] ?></td>
                                                    <td>
                                                        <button class="btn btn-warning-light btn-sm" id="edit<?= $estLoc['id'] ?>"     data-bs-toggle="modal" data-name="<?= $estLoc['name'] ?>" data-code="<?= $estLoc['code'] ?>" data-id=<?= $estLoc['id'] ?> data-reg="<?= $estLoc['region_id'] ?>" onclick="saveEstLoc('<?= $estLoc['id'] ?>')" data-bs-target=".editestate" title="View" ><i class="fa fa-pencil"></i></button>
                                                        <button title="Delete" role="button" onclick="delEstLoc('<?= $estLoc['id'] ?>')"  id="del<?= $estLoc['id'] ?>" data-name="<?= $estLoc['name'] ?>"    class="btn btn-danger-light btn-sm" data-id="<?= $estLoc['id'] ?>" data-bs-toggle="modal" data-bs-target=".delestate"> 
															<i class="fa fa-trash-o"></i>
														</button>
                                                    </td>
												</tr>
												<?php endforeach;?>
											</tbody>
										  </table>

									
								

							<!-- Create location -->
							<div class="modal fade newestate" tabindex="-1" id="newloc" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg" >
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
														<form class="form" method="post"  action="./../../includes/sys-admin/estate/estate-codes/createEstateLocation.php">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-location me-15"></i> <b>Create estate location</b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<div class="col-md-6">
																	<div class="form-group">
																	<label  for="name"  class="form-label">Estate Location Name <span class="text-danger">*</span></label>
																	<input type="text"  id="name" name="name" maxlength="255"  value="<?= old('name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Enter location here eg. Atonsu">
																	<?= error('name') ?>
																	</div>
																</div>
																<div class="col-md-6">
																	<div class="form-group">
																	<label  for="code"  class="form-label">Estate Code <span class="text-danger">*</span></label>
																	<input type="text"  id="code" name="code" max="3"  value="<?= old('code') ?>" required   autocomplete="off" class="form-control" placeholder="Enter code eg. ATN">
																	<?= error('code') ?>
																	</div>
																</div>
																<div class="col-md-12">
																	<div class="form-group">
																	<label  for="region"  class="form-label">Region <span class="text-danger">*</span></label>
																	<select id="region" name="region_id" class=" form-control" required>
																		<option value="">Select</option>
																		<?php foreach($regions as $region): ?>
																			<option value="<?= $region['id'] ?>" <?= $region['id'] == old('region_id') ? 'selected' : ''?>><?= $region['name'] ?></option>
																		<?php endforeach ?>
																	</select>

																	<?= error('region_id') ?>
																	</div>
																</div>
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right" style="width: 100%;">
																<button type="button" class="btn btn-warning-light float-end" data-bs-dismiss="modal" aria-label="Close">
																	Close
																</button>
																<button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;">Submit</button>
															</div>  
														</form>
													</div>
												</div>
											
											</div>
											<!-- /.modal-dialog -->
							</div>

							<!-- View location -->
							<div class="modal fade editestate" tabindex="-1" id="editloc" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg" >
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
														<form class="form" method="post" id="saveestloc"  action="">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-location me-15"></i> <b> estate location - <span id="editest_name"></span></b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<div class="col-md-6">
																	<div class="form-group">
																	<label  for="editname"  class="form-label">Estate Location Name <span class="text-danger">*</span></label>
																	<input type="text"  id="editname" name="name" maxlength="255"  value="<?= old('name') ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Enter location here eg. Atonsu">
																	<?= error('name') ?>
																	</div>
																</div>
																<div class="col-md-6">
																	<div class="form-group">
																	<label  for="editcode"  class="form-label">Estate Code <span class="text-danger">*</span></label>
																	<input type="text"  id="editcode" name="code" max="3"  value="<?= old('code') ?>" required   autocomplete="off" class="form-control" placeholder="Enter code eg. ATN">
																	<?= error('code') ?>
																	</div>
																</div>
																<div class="col-md-12">
																	<div class="form-group">
																	<label  for="editregion"  class="form-label">Region <span class="text-danger">*</span></label>
																	<select id="editregion" name="region_id" class="select-picker form-control" required>
																		<option value="">Select</option>
																		<?php foreach($regions as $region): ?>
																			<option value="<?= $region['id'] ?>" <?= $region['id'] == old('region_id') ? 'selected' : ''?>><?= $region['name'] ?></option>
																		<?php endforeach ?>
																	</select>

																	<?= error('region_id') ?>
																	</div>
																</div>
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right" style="width: 100%;">
																<button type="button" class="btn btn-warning-light float-end" data-bs-dismiss="modal" aria-label="Close">
																	Close
																</button>
																<button type="submit" class="btn btn-primary float-end" style="margin-right: 8px;">Save</button>
															</div>  
														</form>
													</div>
												</div>
											
											</div>
											<!-- /.modal-dialog -->
							</div>

						  <!-- Delete location -->
							<div class="modal fade delestate" id="del" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg">
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
														<form class="form" method="post" id="delestform" action="">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-trash-o me-15"></i> <b>Delete <span id="del_est_name"></span></b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<p>This action can't be reverted.</p>
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right">
																<a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal" aria-label="Close">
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
			
	

		 <!-- Specific javascript files for this page will be here -->
		<?php include '../../layouts/admin/scripts-new.php' ?>
		
		
			<script>

				function saveEstLoc(id){
					let element = '#edit' + id
					let item = document.querySelector(element);  
			
					let editName = document.querySelector('#editname')
					let editCode = document.querySelector('#editcode')
					let editRegion = document.querySelector('#editregion')

					editName.value = item.dataset.name
					editCode.value = item.dataset.code
	
					for (let index = 0; index < editRegion.options.length; index++) {
						if (editRegion.options[index].value == item.dataset.reg) {
							editRegion.options[index].selected = true
						}
					}
					

					document.querySelector('#editest_name').innerHTML = item.dataset.name; 
					document.querySelector('#saveestloc').setAttribute('action', '../../includes/sys-admin/estate/estate-codes/updateEstateLocation.php?id=' + item.dataset.id);
				}

				
				function delEstLoc(id) {
					let element = '#del' + id
					let item = document.querySelector(element);  
					document.querySelector('#del_est_name').innerHTML = item.dataset.name; 
					console.log(item.dataset.name);
					document.querySelector('#delestform').setAttribute('action', '../../includes/sys-admin/estate/estate-codes/deleteEstateLocation.php?id=' + item.dataset.id);
				}


			</script>
			<script>
				document.addEventListener('DOMContentLoaded', function() {

					const error = document.querySelectorAll('#error')
			
					if(error.length > 0) {

						window.onload = () => {
						 $('#newloc').modal('show');
						  }
					}
				})

			</script>

	
			
	

	
		
	</body>
</html>
