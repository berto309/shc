<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // includes date
require_once '../../includes/sys-admin/billings/payments/getPaymentStats.php'; // get payment stats
$title = 'Transactions Dashboard - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link">Account Management</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="">Transactions Dashboard</a>
								  </li>
								</ul>
							</div>
								
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>Transactions Dashboard</b>
									</span>
								  </h4>
								</div>
							</div>

							<div class="col-12">
								<div class="row">
                                        <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Transactions (GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"><?= roundOff($billStats['total_bills']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="ticket-chart" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Payments (GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"><?= roundOff($billStats['total_payments']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="ticket-chart" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500"> Pending Transactions (GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"><?= roundOff($paymentStats['pending_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart" class="me-15"></div>
                                                    </div>  
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Failed/Error Transactions
													(GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"> <?= roundOff($paymentStats['failed_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart-2" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Cash Payments
													(GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"> <?= roundOff($paymentStats['cash_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart-2" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total MoMo Payments
													(GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"> <?= roundOff($paymentStats['momo_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart-2" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Cheque Payments
													(GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"> <?= roundOff($paymentStats['cheque_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart-2" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Bank Transfer Payments
													(GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"> <?= roundOff($paymentStats['bank_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart-2" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-lg-4 col-12">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div>
                                                    <h4 class="fw-500">Total Payments - Others
													(GHS)</h4>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h2 class="m-0 fw-600"> <?= roundOff($paymentStats['others_total']) ?></h2>
                                                    </div>
                                                    <div>											
                                                        <div id="sales-chart-2" class="me-15"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
								  <i class="fa fa-envelope"></i> Send SMS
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
		
		<!-- Vendor JS -->
		<?php include('../../layouts/admin/scripts-new.php') ?>
		
	</body>
</html> 