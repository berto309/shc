<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // get date
require_once '../../includes/sys-admin/billings/getBatchGeneratedBills.php';  // get batch generated bills
$title = 'Batch Bill Report - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link" href="./../billings/batch-bill-generation.php">Batch Bill Generation</a>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Batch Bill Report</d>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>Batch Bill Report</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
								<div class="container-fluid bg-white p-4">
								<!-- Grid -->
								<div class="d-flex align-items-center">
									<div>
										<img src="../../resources/images/shc.png-removebg-preview.png" class="img-fluid" style="width: 160px; height: auto;" alt="SHC Logo" />
									</div>
									<div class="flex-grow-1 text-center">
										<h1 class="display-6 fw-bold" style="color: #C81E1E;">STATE HOUSING COMPANY LTD.</h1>
										<div>
											<p class="text-dark fs-5 fw-bold">Ring Road West, Adjacent To Barclays Bank</p>
											<p class="text-dark fs-5 fw-bold">P.O. Box 2753, ACCRA Tel: 0302 221 422 / Fax: 221402 / 234749</p>
										</div>
									</div>
								</div>

								<!-- Report Header -->
								<div class="mt-5 text-center">
									<p class="fs-4 text-dark fw-bold">STATE HOUSING COMPANY LIMITED</p>
								</div>
								<hr class="my-2">
								<div class="text-center">
									<p class="fs-5 text-dark text-uppercase fw-bold">
										<?= $batch['bill_type']; ?> REPORT FOR YYYY
									</p>
								</div>
								<hr class="my-2">

    					<!-- Report Info -->
						<div class="d-flex justify-content-between">
							<p class="mb-2">
								<span class="fw-bold">DATE:</span> <?php echo (new Date($batch['created_at']))->format('d-F-Y')?>
							</p>
							<p class="mb-2">
								<span class="fw-bold">TOTAL BILLS COUNT:</span> <?= $invoices1['numberBil']; ?>
							</p>
						</div>

						<!-- Table -->
						<div class="mt-4 table-responsive">
							<table class="table table-bordered table-hover">
								<thead>
									<tr style="background: #F9FAFB;">
										<th>Account No</th>
										<th>File No</th>
										<th>Client</th>
										<th>Bill Type</th>
										<th>Plot Size</th>
										<th>Rate</th>
										<th>No of Years</th>
										<th>Bill Amount (GHS)</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($invoices as $invoice): ?>
									<tr class="text-center">
										<td><?= $invoice['account_no'] ?></td>
										<td><?= $invoice['file_no'] ?></td>
										<td><?= $invoice['client'] ?></td>
										<td><?= $invoice['code'] ?></td>
										<td><?= $invoice['plot_size'] ?></td>
										<td><?= $invoice['rate'] ?></td>
										<td><?= $invoice['no_of_years'] ?></td>
										<td><?php roundOff($invoice['bill_amount']); ?></td>
									</tr>
									<?php endforeach; ?>
									<tr class="text-center">
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td class="fw-bold">TOTAL AMOUNT</td>
										<td class="fw-bold"><?php roundOff($invoices1['sumBill']); ?></td>
								   </tr>
									<?php if (empty($invoices)): ?>
									<tr>
										<td colspan="8" class="text-center">No data</td>
									</tr>
									<?php endif; ?>
								</tbody>
							</table>
						</div>

						

						<!-- Buttons -->
						<div class="mt-4 d-flex justify-content-end gap-3">
							<a href="./download-bill-report-pdf.php?id=<?= $batch['id'] ?>" class="btn btn-danger">
								<i class="ti-download"></i> Bill PDF
							</a>
							<a href="./print-batch-bill-report.php?id=<?= $batch['id'] ?>" class="btn btn-primary">
							<i class="ti-printer"></i>
							Print
							</a>
						</div>
				</div>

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
