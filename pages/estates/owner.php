<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes Date
require_once '../../includes/sys-admin/estate/showOwner.php'; // show selected owner
$title = 'Property Owner - SHC Office Automation System'; // title in <head></head> tag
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
					<a class="nav-link"  href="../estates/property-owners.php">Property Owners</a>
				  </li>
				  <li class="nav-item">
					<a class="nav-link">Owner's Profile</a>
				  </li>
				</ul>
			</div>
			
		
			<div class="col-xl-12 col-12">
				<div class="box box-body">
				  <h4>
					<span class="text-uppercase">
					 <b>Property Owner's Profile</b>
					</span>
				  </h4>
				</div>
			</div>		

		  <div class="col-12 col-lg-4 col-xl-4">
			 <div class="box box-widget widget-user">
				<!-- Add the bg color to the header using any of the bg-* classes -->
				<div class="widget-user-header bg-img bbsr-0 bber-0" style="background: url('../../resources/images/gallery/full/10.jpg') center center;" data-overlay="5">
				  <h3 class="widget-user-username text-white"><?= $owner['first_name'] . ' ' . $owner['other_names'] . ' ' . $owner['last_name'] ?></h3>
				  <!-- <h6 class="widget-user-desc text-white">Occupation Here</h6> -->
				</div>
				<div class="widget-user-image">
				  <img class="rounded-circle" src="../../resources/images/user3-128x128.jpg" alt="User Avatar">
				</div>
				<div class="box-footer">
				  <div class="row justify-content-center">
					<div class="col-sm-4">
					  <div class="description-block">
						<h5 class="description-header"><?= count($estates) ?></h5>
						<span class="description-text">ESTATES</span>
					  </div>
					  <!-- /.description-block -->
					</div>
					<!-- /.col -->
					<!-- <div class="col-sm-4 be-1 bs-1"> -->
					  <!-- <div class="description-block">
						<h5 class="description-header">550</h5>
						<span class="description-text">Bill</span>
					  </div> -->
					  <!-- /.description-block -->
					<!-- </div> -->
					<!-- /.col -->
					<!-- <div class="col-sm-4">
					  <div class="description-block">
						<h5 class="description-header">0</h5>
						<span class="description-text">BILLS</span>
					  </div>
					</div> -->
					<!-- /.col -->
				  </div>
				  <!-- /.row -->
				</div>
			  </div>
			  <div class="box">
				<div class="box-body box-profile">  
				<h4>
					<span class="text-uppercase">
					 <b>Ground Rent Breakdown</b>
					</span>
				  </h4>          
				  <div class="row">
					<div class="col-12">
						<div>
							<p>
								<b>Total Bills(GHS) :</b><span class="text-gray ps-10" style="color: red; text-decoration-line: underline; text-decoration-style: double;"><?=roundOff($totalBillAmount);?></span>
							</p>
							<p >
								<b>Amount Paid(GHS) :</b><span class="text-gray ps-10" style="color: green; text-decoration-line: underline; text-decoration-style: double;"><?=roundOff($totalPaidAmount);?></span>
							</p>
							<p>
								<b>Account Bal(GHS) :</b>
								<?php if ($accountBal > 0):?>
								<span class="text-gray ps-10" style="color: red; text-decoration-line: underline; text-decoration-style: double;"><?=roundOff($accountBal);?></span>
								<?php else:?>
								<span class="text-gray ps-10" style="color: green; text-decoration-line: underline; text-decoration-style: double;">
									(<?php
										$final_result = $accountBal * -1;
										roundOff($final_result)
									;?>)
								</span>
								<?php endif;?>
							</p>
						</div>
					</div>
				  </div>
				</div>
				<!-- /.box-body -->
			  </div>
		  </div>

			<div class="col-12 col-lg-8 col-xl-8">
				
			  <div class="nav-tabs-custom">
				<ul class="nav nav-tabs">
				  <li><a class="active" href="#profile" data-bs-toggle="tab">Profile</a></li>
				  <li><a href="#estates" data-bs-toggle="tab">Estates</a></li>
				  <li><a href="#payhistory" data-bs-toggle="tab">Payment History</a></li>
				  <?php if(can(EDIT_PROPERTY_OWNER)): ?>
				  <li><a href="#updateowner" data-bs-toggle="tab">Update</a></li>
				  <?php endif ?>
				</ul>

				<div class="tab-content">

				 <div class="active tab-pane" id="profile"> 

				 <div class="box b-1 no-shadow">
					  <div class="media bb-1 border-fade">
							<img class="avatar avatar-lg" src="../../resources/images/shc.png-removebg-preview.png" alt="...">
							<div class="media-body">
							  <p>
								<strong><?=  $owner['owner_title'] . ' ' . $owner['first_name'] . ' ' . $owner['other_names'] . ' ' . $owner['last_name'] ?></strong>
							  </p>
							  <p><strong>Wallet: GHS <?=roundOff($owner['owner_wallet']);?></strong></p>
							</div>
					  </div>
					  
					  
						<div class="col-12">
							<div>
								<p>
									<b>Title :</b> <span class="text-gray ps-10"><?= $owner['owner_title'];?></span> 
								</p>
								<p>
									<b>First name :</b> <span class="text-gray ps-10"><?= $owner['first_name'];?></span> 
								</p>
								<p>
									<b>Other names :</b>
									<?php if($owner['other_names']): ?>
									<span class="text-gray ps-10"><?= $owner['other_names'];?></span>
									<?php else: ?>
									<span class="text-gray ps-10">-</span>
                  <?php endif ?>
								</p>
								<p>
									<b>Last name :</b><span class="text-gray ps-10"><?= $owner['last_name'];?></span>
								</p>
								<p>
									<b>Email :</b><span class="text-gray ps-10"><?= $owner['email'];?></span>
								</p>
								<p>
									<b>Contact :</b><span class="text-gray ps-10"><?= $owner['phone'];?></span>
								</p>
								<p>
									<b>Address :</b><span class="text-gray ps-10"><?= $owner['address'];?></span>
								</p>
								<p>
									<b>Ghana Post :</b><span class="text-gray ps-10"><?= $owner['ghana_post'];?></span>
								</p>
								<p>
									<b>Country :</b><span class="text-gray ps-10"><?= $owner['country'];?></span>
								</p>
								<p>
									<b>Notify via :</b><span class="text-gray ps-10"><?= $owner['notify_via'] === 'Both' ? 'Both SMS and E-mail' : $owner['notify_via'] ?></span>
								</p>
							</div>
						</div>

					</div>
  
				  </div>    
				  <!-- /.tab-pane -->

				  <div class="tab-pane" id="estates">			

					<div class="box no-shadow">				
					<!-- Post -->
									<!-- /.box-header -->
									<div class="box-body">
										<div class="table-responsive">
										  <table id="ownerestates" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>Account Number</th>
													<th>Estate(Address)</th>
													<th>Estate(Location)</th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($estates as $display_estate):?>
												<tr>
													<td><a href="./view-estate.php?id=<?=$display_estate['account_no'];?>" class="text-primary"><?=$display_estate['account_no'];?></a></td>
													<td><?=$display_estate['estate_address'];?></td>
													<td><?= $display_estate['estate_name'] ?></td>
													<td>
														<a href="./view-estate.php?id=<?=$display_estate['account_no'];?>" class="btn btn-primary-light btn-sm">
															View
														</a>
													</td>
												</tr>
												<?php endforeach;?>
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
					<!-- /.post -->
				   </div>

				  </div>
				  <!-- /.tab-pane -->

				   <div class="tab-pane" id="payhistory">			

					<div class="box no-shadow">				
					<!-- Post -->
									<!-- /.box-header -->
									<div class="box-body">
                                    	<div class="table-responsive">
											<table id="ownerpayhistory" class="table table-bordered table-striped">
												<thead>
													<tr>
											            <th style="white-space:nowrap">
											                Date
											            </th> 
											            <th style="white-space:nowrap">
											                Amount (GHS)
											            </th> 
											            <th style="white-space:nowrap">
											                Payer Name
											            </th>
											            <th style="white-space:nowrap">
											                Payer Contact
											            </th>
											            <th style="white-space:nowrap">
											                Transaction Id
											            </th>
											            <th style="white-space:nowrap">
											                Cashier
											            </th>
											            <th style="white-space:nowrap">
											                Payment Status
											            </th>
											            <th style="white-space:nowrap">
											                Payment source
											            </th>
											            <th style="white-space:nowrap">
											                Transaction Channel
											            </th>
											            <th style="white-space:nowrap">
											                Action
											            </th>
													</tr>
												</thead>
												<tbody>
													<?php foreach ($payHistories as $payHistory):?>
													<tr>
														<td style="white-space: nowrap;">
															<?= convertDateGMT($payHistory['payment_date']) ?>
														</td>
														<td style="white-space: nowrap;"><?=roundOff($payHistory['amount']);?></td>

														<td style="white-space: nowrap;">
                                                            <?= $payHistory['payer_name'] ?>
                                                        </td>
                                                        <td style="white-space: nowrap;">
                                                            <?= $payHistory['payer_contact'] ?>
                                                        </td>
														<td style="white-space: nowrap;"><?= $payHistory['transaction_id'] ?></td>
														<td style="white-space: nowrap;"><?= $payHistory['cashier'] ?></td>
														<td style="white-space: nowrap;">
                                                            <?php if($payHistory['status'] === SUCCESS): ?>
                                                            <span
                                                                class="badge badge-success"><?= $payHistory['status'] ?></span>
                                                            <?php elseif($payHistory['status'] === PENDING): ?>
                                                            <span
                                                                class="badge badge-warning"><?= $payHistory['status'] ?></span>
                                                            <?php else: ?>
                                                            <span
                                                                class="badge badge-info"><?= $payHistory['status'] ?></span>
                                                            <?php endif ?>
                                                        </td>
														<td style="white-space: nowrap;"><?= $payHistory['payment_source'] ?></td>
														<td style="white-space: nowrap;">
															<?= $payHistory['transaction_channel']  ?>
														</td>
														<td style="white-space: nowrap;">
                                                            <?php if(can(ALL_PAYMENT_HISTORIES)): ?>
																<div class="d-flex gap-3 me-4">
                                                                <div class="d-flex gap-3 ">
                                                                    <a href="./../transactions/payment-history-receipt.php?id=<?= $payHistory['transaction_id'] ?>"
                                                                        class="btn btn-primary-light btn-sm">
                                                                        View Receipt
                                                                    </a>
                                                                </div>
                                                                <a href="./../transactions/detail-payments.php?id=<?= $payHistory['transaction_id'] ?>"
                                                                    class="btn btn-primary-light btn-sm">
                                                                    View Details
                                                                </a>
                                                            </div>
															<?php endif ?>
                                                        </td>
													</tr>
													<?php endforeach;?>
												 </tbody>
											</table>
										</div>
									</div>
									<!-- /.box-body -->
					<!-- /.post -->
				   </div>

				  </div>
				  <!-- /.tab-pane -->
				  <?php if(can(EDIT_PROPERTY_OWNER)): ?>
				  <div class="tab-pane" id="updateowner">		

					<div class="box no-shadow">		
						<a href="../estates/edit-property-owner.php?id=<?= $owner['id'] ?>" class="btn btn-primary btn-md col-3">Click To Update</a>
					</div>			  
				  </div>
				  <?php endif ?>
				  <!-- /.tab-pane -->
				</div>
				<!-- /.tab-content -->
			  </div>
			  <!-- /.nav-tabs-custom -->
			</div>
			<!-- /.col -->

		  </div>
		  <!-- /.row -->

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
								  <i class="ti-save-alt"></i> Generate Bill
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
		
		

  
		<!-- Vendor JS -->
		<?php include '../../layouts/admin/scripts-new.php'; ?>
		
		<script>
        $(document).ready(function() {
            $('#ownerpayhistory').DataTable({
                ordering: false,
				dom: 'Bfrtip',
				buttons: [
					'copy', 'csv', 'excel', 'pdf', 'print'
				]
            });

            $('#ownerestates').DataTable({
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