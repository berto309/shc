<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/billings/getBatchGeneratedBills.php';  // get batch generated bills
$title = 'Batch Bill Report - SHC Office Automation System'; // title in <head></head> tag
?>

<!DOCTYPE html>
<html lang="en">		  
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="./../../resources/images/shc.png-removebg-preview.png">
    <title><?= isset($title) ? $title : 'Admin - SHC Office Automation System' ?></title>
    
    <!-- Vendors Style-->
    <link rel="stylesheet" href="../../resources/assets/css/vendors_css.css">
      
    <!-- Style-->  
    <link rel="stylesheet" href="../../resources/assets/css/style.css">
    <link rel="stylesheet" href="../../resources/assets/css/skin_color.css">
    <link rel="stylesheet" href="../../resources/assets/css/custom.css">
    <link rel="stylesheet" href="./../../resources/css/flowbite.min.css" />
   <style>
     [x-cloak] > * {
        display: none;
    }
    .choices {
      width: 100%;
      margin-bottom: 0;
    }
    .iti--inline-dropdown {
      width: 100%;
    }
   </style>
</head>
	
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
									<a class="nav-link">Billing Management</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link" href="">Batch Bill Report</a>
								  </li>
								</ul>
							</div>
								
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
									 <b>Batch Bill Report</b>
									</span>
								  </h4>
								</div>
							</div>

							<div class="col-12">
								<div class="box">
									<!-- /.box-header -->
									<div class="box-body">
                                    <div class="pt-6">
            <div class="w-full relative overflow-x-auto  p-4 bg-white rounded-lg  sm:p-6">
                <div class="w-full md:px-2">
                     
                                    <!-- Grid -->
                                    <div class="flex items-center md:px-8">
                                        <div>
                                            <img src="../../resources/images/shc.png-removebg-preview.png"
                                                class="w-40 h-30" alt="" />
                                        </div>

                                        <div class="flex-1 text-center leading-3 space-y-5">
                                            <h1 class="text-red-700 text-4xl font-bold tracking-wider"> 
                                                STATE HOUSING COMPANY LTD. 
                                            </h1>
                                            <div>
                                                <p class="text-gray-800 text-lg font-bold">Ring Road West, Adjacent
                                                    To Barclays Bank</p>
                                                <p class="text-gray-800 text-lg font-bold">P.O. Box 2753, ACCRA Tel:
                                                    0302 221 422 / Fax: 221402 / 234749</p>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="mt-24 w-full text-center">
                                    <p class="text-lg text-gray-800 font-[400] mx-auto font-bold">
                                        STATE HOUSING COMPANY LIMITED
                                    </p>
                                    </div>
                                    <div class="text-center font-thin h-0.5 bg-gray-600"></div>
                                    <div class=" w-full text-center">
                                    <p class="text-lg text-gray-800 py-1 font-[400] mx-auto" style="text-transform: uppercase; font-weight: bolder;">
                                       <?= $batch['bill_type'];?> REPORT FOR YYYY
                                    </p>
                                    </div>

                                    <div class="text-center font-thin h-0.5 bg-gray-600"></div>
                                    <div class="flex justify-between items-center">
                                    <p>
                                        <span  class="font-bold">DATE:</span> <?= $batch['created_at'];?>
                                    </p>
                                    <p>
                                        <span  class="font-bold">TOTAL BILLS COUNT:</span> <?=$invoices1['numberBil'];?>
                                    </p>
                                    </div>

                                   <div class="mt-5 overflow-x-auto text-sm">
                                        <div class="whitespace-nowrap flex">
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-t text-center border-l  w-[18%]">
                                                <span>Account No</span> 
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-t text-center border-l  w-[18%]">
                                                <span>File No</span> 
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center  w-[18%]">
                                                <span>Client</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center  w-[18%]">
                                                <span>Bill Type</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center  w-[18%]">
                                                <span>Plot Size</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center   w-[18%]">
                                                <span>Rate</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2 border-l border-t text-center border-r  w-[18%]">
                                                <span>No of Years</span>
                                            </div>
                                            <div class="whitespace-nowrap font-bold flex-1 p-2  border-l border-t text-center   w-[18%]">
                                                <span>Bill Amount</span>
                                            </div>
                                        </div>

                                        <?php foreach ($invoices as $invoice):?>
                                            <div class="whitespace-nowrap flex ">
                                                <div class="text-center flex-1 p-2 border-r border-t border-l border-b w-[18%]">
                                                    <span><?= $invoice['account_no'] ?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-r border-t border-l border-b w-[18%]">
                                                    <span><?= $invoice['file_no'] ?></span>
                                                </div>
                                                <div class="text-center flex-1 border-r p-2 border-t border-b w-[18%]">
                                                    <span><?= $invoice['client'];?></span>
                                                </div>
                                                <div class="text-center flex-1 border-r p-2 border-t border-b w-[18%]">
                                                    <span><?= $invoice['code'];?></span>
                                                </div>

                                                <div class="text-center flex-1 border-r p-2 border-t border-b w-[18%]">
                                                    <span><?= $invoice['plot_size'];?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-t border-r border-b w-[18%]">
                                                    <span><?= $invoice['rate'];?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-t border-r border-b w-[18%]">
                                                    <span><?= $invoice['no_of_years'];?></span>
                                                </div>
                                                <div class="text-center flex-1 p-2 border-t border-r border-b w-[18%]">
                                                    <span><?php roundOff($invoice['bill_amount']);?></span>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                        <?php if(empty($invoices)): ?>
                                            <td colspan="12" class="text-center py-4">No data</td>
                                        <?php endif ?>
                                   </div>

                                   <div class="mt-5  text-sm w-1/2">
                                        <div class="whitespace-nowrap flex ">
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-l text-center border-b w-1/6">
                                                <span>TOTAL AMOUNT</span> 
                                            </div>
                                            <div class="whitespace-nowrap flex-1 p-2 border-t border-x text-center  border-b w-1/6">
                                                <span><?php roundOff($invoices1['sumBill']);?></span>
                                            </div>
                                           
                                        </div>
                                      
                                   </div>

                                     <!-- Buttons -->
                                        <div class="mt-6 flex justify-end gap-x-3 mr-4">
                                            <a class="py-2 px-3 inline-flex justify-center items-center gap-2 rounded-lg border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-transparent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-neutral-800 dark:hover:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:hover:text-white dark:focus:ring-offset-gray-800"
                                                href="./download-bill-report-pdf.php?id=<?= $batch['id'] ?>">
                                                <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                    <polyline points="7 10 12 15 17 10" />
                                                    <line x1="12" x2="12" y1="15" y2="3" />
                                                </svg>
                                                Bill PDF
                                            </a>
                                            <a class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                                                href="./print-batch-bill-report.php?id=<?= $batch['id'] ?>">
                                                <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="6 9 6 2 18 2 18 9" />
                                                    <path
                                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                                    <rect width="12" height="8" x="6" y="14" />
                                                </svg>
                                                Print
                                            </a>
                                        </div>
                                        <!-- End Buttons -->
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
	   <?php include '../../layouts/admin/scripts-new.php' ?>
		
	</body>
</html>