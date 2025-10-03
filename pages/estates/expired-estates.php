<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/getExpiredEstates.php'; // get expired estates
$title = 'Expired Estates - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../estates/estates.php">Estates</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Expired Estates</div>
								  </li>
								</ul>
							 </div>
								
							 <div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>All Expired Estates</b>
									</span>
								  </h4>
								</div>
							 </div>

							 <div class="col-xl-8 col-12">
								<div class="box box-body">
								  <h6>
									<span class="text-uppercase">Total Number of Expired Estates</span>
								  </h6>
								  <br>
								  <p class="fs-26"><?= count($estates) ?></p>

								  <div class="progress progress-xxs mt-0 mb-10">
									<div class="progress-bar bg-danger" role="progressbar" style="width: 0%; height: 4px;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
								  </div>
								  <div class="fs-12"><i class="ion-arrow-graph-down-right text-success me-1"></i> Expired estates</div>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
									
									<!-- /.box-header -->
									<div class="box-body" x-data="estates">
										
										<div class="table-responsive">
										  <table id="expests"  class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Account Number</th>
													<th>Estate(Location)</th>
													<th>Owner/Leasee</th>
													<th>Status</th>
													<th>Estate(Address)</th>
													<th>Contact</th>
													<th>Created by</th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($estates as $est):?>
												<tr>
													<td style="white-space: nowrap;"><a href="./view-estate.php?id=<?= $est['account_no']?>" class="text-primary"><?= $est['account_no'] ?></a></td>
													<td style="white-space: nowrap;"><?=$est['estate_name']?></td>
													<td style="white-space: nowrap;"><?= $est['owner_title'] . ' ' . $est['first_name'] . ' ' . $est['other_names'] . ' ' . $est['last_name']?></td>
													<td style="white-space: nowrap;">
														<span class="btn <?= $est['account_status'] === 'Active' ? 'btn-info' : 'btn-success' ?> btn-sm btn-bold d-lg-block"><?= $est['account_status'] ?></span>
													</td>
													<td style="white-space: nowrap;"><?= $est['estate_address'] ?></td>
													<td style="white-space: nowrap;"><?= $est['phone'] ?></td>
													<td style="white-space: nowrap;"><?= $est['created_by'] ?></td>
													<td>
														<?php if(is_null($est['media'])): ?>
															<button title="View Picture" 
															  id="nopic<?= $est['account_no'] ?>" 
															  
															  onclick="let item = document.querySelector('#nopic<?= $est['account_no'] ?>'); document.querySelector('#nopicname').innerHTML = item.dataset.picture"		 
															  class="btn btn-primary-light btn-sm" data-picture="<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>" data-bs-toggle="modal" data-bs-target=".nopicture">
															  <i class="fa fa-image"></i>
														    </button>
														<?php else: ?>
															<button title="View Picture" 
															 id="pic<?= $est['account_no'] ?>"  
															 
															 onclick="let item = document.querySelector('#pic<?= $est['account_no'] ?>'); document.querySelector('#image').setAttribute('src', item.dataset.img);  document.querySelector('#picname').innerHTML = '<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>'"
															 data-img="<?= "../../media/" . PROPERTY_IMAGES . '/' . $est['media'] ?>"
															 class="btn btn-primary-light btn-sm" data-bs-toggle="modal" data-bs-target=".showpicture">
															<i class="fa fa-image"></i>
															</button>
														<?php endif ?>
													
														<button title="Generate Bill"  id="bill<?= $est['account_no'] ?>" data-est="<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>" role="button" onclick="let item = document.querySelector('#bill<?= $est['account_no'] ?>');
														 document.querySelector('#billest_name').innerHTML = item.dataset.est;
														  let client = document.querySelector('#client_id'); client.setAttribute('value', '<?= $est['owner'] ?>');  let estate = document.querySelector('#estate_id'); estate.setAttribute('value', '<?= $est['id'] ?>')"   class="btn btn-success-light btn-sm" data-est="<?= $est['id'] ?>" data-bs-toggle="modal" data-bs-target=".visa_type_input">
															<i class="fa fa-file-text"></i>
														</button>
													
														<button title="Delete" role="button" onclick="let item = document.querySelector('#del<?= $est['account_no'] ?>');  document.querySelector('#est_name').innerHTML = '<?= $est['account_no'] ?>'; document.querySelector('#delestform').setAttribute('action', '../../includes/sys-admin/estate/deleteEstate.php?id=<?= $est['id'] ?>');"  id="del<?= $est['account_no'] ?>" @click="deleteEstate(<?= $est['id'] ?>, '<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>')" id="<?= $est['account_no'] ?>"   class="btn btn-danger-light btn-sm" data-est="<?= $est['id'] ?>" data-bs-toggle="modal" data-bs-target=".delestate">
															<i class="fa fa-trash-o"></i>
														</button>
														
														
													</td>
												</tr>
												<?php endforeach;?>
											</tbody>
										  </table>

										  <div class="modal fade showpicture" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg">
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
													
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-image me-15"></i> 
																	<b><span id="picname"></span>
																	<!-- <b><span x-text="est_name"></span> -->
																</b>
																</h4>
																<hr class="my-15">

																<!-- <div class="d-flex justify-content-center align-items-center" x-show="imageUrl"> -->
																<div class="d-flex justify-content-center align-items-center">
																<!-- <img :src="imageUrl" alt="user" style="width: 384px; height:384px;" class="bbsr-0 bber-0"> -->
																<img id="image" src="" alt="user" style="width: 384px; height:384px;" class="bbsr-0 bber-0">
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right w-100">
																<a type="button" class="btn btn-danger-light me-1  pull-right" data-bs-dismiss="modal" aria-label="Close">
																Close
																</a>
																
															</div>  
														
													</div>
												</div>
											
											</div>
											<!-- /.modal-dialog -->
								</div>

								

							<div class="modal fade nopicture" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
											<div class="modal-dialog modal-lg">
												<div class="modal-content"  style="border-radius: 10px;">
													<div class="modal-header">
														<h4 class="modal-title" id="myLargeModalLabel"></h4>
														<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
													</div>
													<div class="modal-body">
															<div class="box-body">
																<h4 class="box-title text-dark text-uppercase mb-0">
																	<i class="fa fa-trash-o me-15"></i> 
																	<b><span id="nopicname"></span>
																	<!-- <b><span x-text="est_name"></span> -->
																</b>
																</h4>
																<hr class="my-15">

																<div class="row">
																<p>No image found</p>
																</div>
															</div>
															<!-- /.box-body -->
															<div class="box-footer pull-right">
																<a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal" aria-label="Close">
																Close
																</a>
																
															</div>  
													
													</div>
												</div>
											
											</div>
											<!-- /.modal-dialog -->
								</div>

							<div class="modal fade delestate" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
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
																	<i class="fa fa-trash-o me-15"></i> <b>Delete <span id="est_name"></span></b>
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


							<div class="modal fade visa_type_input" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
									<div class="modal-dialog modal-lg">
										<div class="modal-content"  style="border-radius: 10px;">
											<div class="modal-header">
												<h4 class="modal-title" id="myLargeModalLabel"></h4>
												<a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
											</div>
											<div class="modal-body">
												<form class="form" id="genbillform" method="post" action="../../includes/sys-admin/billings/generateBill.php">
													<div class="box-body">
														<h4 class="box-title text-dark text-uppercase mb-0">
															<i class="ti-file me-15"></i> <b>Generate Single Bill for 
																<span id="billest_name"></span>
																<!-- <span x-text="est_name"></span> -->
															</b>
														</h4>
														<hr class="my-15">

														<div class="row">
														<div class="col-md-6">
															<div class="form-group">
															<label for="year" class="form-label">Year</label>
															<select class="form-select" name="year" id="year" required>
																<option value="">Select</option>
																<?php
																	$currentYear = date('Y');
																	$startYear = 2024;
																	$endYear = $currentYear + 10;
																	for ($year = $startYear; $year <= $endYear; $year++) {
																		echo "<option value='$year'>$year</option>";
																	}
																	?>
																</select>
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">
															<label for="bill-select" class="form-label">Bill Type</label>
															<select class="form-select" name="bill_type" id="bill-select" required>
																<option value="">Select</option>
															</select>
															</div>
														</div>
														</div>
													</div>
												
													<input type="hidden" name="client_id" id="client_id" value="" />
													<input type="hidden" name="estate_id" id="estate_id" value=""/>
													<!-- /.box-body -->
													<div class="box-footer pull-right">
														<a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal" aria-label="Close">
														Close
														</a>
														<!-- <input type="submit"  class="btn btn-primary">
														<i class="ti-save-alt"></i> Generate Bill /> -->

														<input type="submit" class="btn btn-primary" value="General Bill" />
													</div>  
												</form>
											</div>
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

		 <!-- Specific javascript files for this page will be here -->
		 <script src="../../resources/js/components/estates.js"></script>
		 <script src="./../../resources/js/choices.min.js"></script>
		<?php include '../../layouts/admin/scripts-new.php' ?>

		<script>
        $(document).ready(function() {
            $('#expests').DataTable({
                ordering: false,
				dom: 'Bfrtip',
				buttons: [
					'copy', 'csv', 'excel', 'pdf', 'print'
				]
            });

        });
    </script>

	</body>
</html>
