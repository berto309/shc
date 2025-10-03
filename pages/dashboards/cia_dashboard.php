<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'EO Dashboard - SHC Office Automation System'; // title in <head></head> tag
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
							<div class="col-xxl-3 col-lg-6 col-12">
								<div class="box pull-up">
									<div class="box-body">
										<div>
											<h4 class="fw-500">Replies Sent</h4>
										</div>
										<div class="d-flex align-items-center justify-content-between">
											<div>
												<h2 class="m-0 fw-600">18 <small class="fs-12 text-danger">8% <i class="fa-solid fa-caret-down"></i></small> </h2>
											</div>
											<div>											
												<div id="ticket-chart" class="me-15"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-3 col-lg-6 col-12">
								<div class="box pull-up">
									<div class="box-body">
										<div>
											<h4 class="fw-500">Time to Resolve</h4>
										</div>
										<div class="d-flex align-items-center justify-content-between">
											<div>
												<h2 class="m-0 fw-600">4.7<small>s</small> <small class="fs-12 text-success">30% <i class="fa-solid fa-caret-up"></i></small> </h2>
											</div>
											<div>											
												<div id="sales-chart" class="me-15"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-3 col-lg-6 col-12">
								<div class="box pull-up">
									<div class="box-body">
										<div>
											<h4 class="fw-500">Resolve Tickets</h4>
										</div>
										<div class="d-flex align-items-center justify-content-between">
											<div>
												<h2 class="m-0 fw-600">5 <small class="fs-12 text-danger">15% <i class="fa-solid fa-caret-down"></i></small> </h2>
											</div>
											<div>											
												<div id="sales-chart-2" class="me-15"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-3 col-lg-6 col-12">
								<div class="box pull-up bg-dark trophy-box">
									<div class="box-body bg-img flex-grow-1 py-10 mb-1" style="background-position: calc(100% + 0.5rem) bottom; background-size: auto 100%; margin: 10px 10px 0px 0px; background-image: url(../images/svg-icon/color-svg/trophy.png)">  
										<div>
											<h4 class="fw-500 m-0"><span class="text-success">Congratulations</span> John!</h4>
											<p class="">Best Agent of the Week</p>
										</div>
										<div class="d-flex align-items-center fw-500">
											<div class="me-15 w-50 d-table">
												<img src="../../resources/images/card/4.jpg" class="avatar avatar-lg rounded-circle bg-primary-light" alt="">
											</div>
											<div>
												<p class="mb-5"><span class="fs-16">160 </span><small>Tickets Resolved</small></p>
												<div class="d-flex justify-content-between">
													<p><i class="fa-solid fa-paper-plane"></i> 26h</p>
													<p><i class="fa-solid fa-stopwatch"></i> 12m</p>
												</div>
												
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-xl-6">
								<div class="box">
									<div class="d-flex justify-content-between align-items-center box-header b-0 pb-0">
										<h4 class="box-title">All Active Tickets</h4>
										<div>
											<ul class="d-flex list-unstyled text-start">
												<li class="p-10 fs-14"> <i class="fa-solid fa-circle fs-10 text-warning"></i> 15</li>
												<li class="p-10 fs-14"> <i class="fa-solid fa-circle fs-10 text-primary"></i> 23</li>
												<li class="p-10 fs-14"> <i class="fa-solid fa-circle fs-10 text-purple"></i> 18</li>
											</ul>
										</div>
									</div>
									<div class="box-body active-box">
										<div class="box box-body pb-0 pt-15">
											<div class="d-flex justify-content-between align-items-center">
												<div>
													<p class="m-0">Simply dummy text of the printing...</p>
												</div>
												<div class="d-flex align-items-center">
													<p class="m-0 text-fade">4h ago</p>
													<button class="btn btn-sm btn-primary rounded-pill ms-10 py-1">Open</button>
													<i class="fa-regular fa-envelope ms-10 fs-22 text-primary"></i>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table no-border mb-0">
													<tbody>
														<tr>
															<td class="px-0 w-50">
																<img src="../../resources/images/card/4.jpg" class="avatar avatar-lg rounded-circle bg-primary-light" alt="">
															</td>
															<td class="fw-600">
																<p class="m-0">John Rayn</p>
																<p class="m-0 text-fade"><span class="badge badge-sm badge-dot badge-primary me-5"></span>Intermediate</p>
															</td>
															<td class="text-purple"><i class="fa-solid fa-headset w-30 h-30 bg-light align-content-center text-center rounded-3"></i> support</td>
															<td class="fw-500 text-success">Low</td>
															<td class="text-fade px-0 text-end"><i class="fa-regular fa-calendar-days"></i> 8 May 2024</td>
														</tr>	
													</tbody>
												</table>
											</div>
										</div>
										<div class="box box-body pb-0 pt-15">
											<div class="d-flex justify-content-between align-items-center">
												<div>
													<p class="m-0">Simply dummy text of the printing...</p>
												</div>
												<div class="d-flex align-items-center">
													<p class="m-0 text-fade">4h ago</p>
													<button class="btn btn-sm btn-warning rounded-pill ms-10 py-1">New</button>
													<i class="fa-regular fa-envelope ms-10 fs-22 text-primary"></i>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table no-border mb-0">
													<tbody>
														<tr>
															<td class="px-0 w-50">
																<i class="fa-solid fa-user-plus fs-18 text-fade"></i>
															</td>
															<td class="fw-600">
																<p class="m-0 text-fade">Not Assigned yet</p>
															</td>
															<td class="text-purple"><i class="fa-solid fa-headset w-30 h-30 bg-light align-content-center text-center rounded-3"></i> support</td>
															<td class="fw-500 text-success">Low</td>
															<td class="text-fade px-0 text-end"><i class="fa-regular fa-calendar-days"></i> 8 May 2024</td>
														</tr>	
													</tbody>
												</table>
											</div>
										</div>
										<div class="box box-body pb-0 pt-15">
											<div class="d-flex justify-content-between align-items-center">
												<div>
													<p class="m-0">Simply dummy text of the printing...</p>
												</div>
												<div class="d-flex align-items-center">
													<p class="m-0 text-fade">4h ago</p>
													<button class="btn btn-sm btn-warning rounded-pill ms-10 py-1">New</button>
													<i class="fa-regular fa-envelope ms-10 fs-22 text-primary"></i>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table no-border mb-0">
													<tbody>
														<tr>
															<td class="px-0 w-50">
																<img src="../../resources/images/card/1.jpg" class="avatar avatar-lg rounded-circle bg-primary-light" alt="">
															</td>
															<td class="fw-600">
																<p class="m-0">Ethan</p>
																<p class="m-0 text-fade"><span class="badge badge-sm badge-dot badge-warning me-5"></span>Beginner</p>
															</td>
															<td class="text-primary"><i class="fa-regular fa-credit-card w-30 h-30 bg-primary-light align-content-center text-center rounded-3"></i> Payment</td>
															<td class="fw-500 text-success">Low</td>
															<td class="text-fade px-0 text-end"><i class="fa-regular fa-calendar-days"></i> 4 May 2024</td>
														</tr>	
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-6">
								<div class="box">
									<div class="box-header pb-0 b-0">
										<h4 class="box-title">Current Open Ticket per Status</h4>
									</div>
									<div class="box-body">
										<div class="row">
											<div class="col-xl-6 align-content-center text-center">
												<ul class="list-unstyled px-25 text-start">
													<li class="p-10 fs-16"> <i class="fa-solid fa-circle me-5 fs-12 text-success"></i> New <span class="float-end fw-600 text-success">40%</span></li>
													<li class="p-10 fs-16"> <i class="fa-solid fa-circle me-5 fs-12 text-warning"></i> Open <span class="float-end fw-600 text-warning">35%</span></li>
													<li class="p-10 fs-16"> <i class="fa-solid fa-circle me-5 fs-12 text-primary"></i> Pending <span class="float-end fw-600 text-primary">30%</span></li>
													<li class="p-10 fs-16"> <i class="fa-solid fa-circle me-5 fs-12 text-info"></i> Resolved <span class="float-end fw-600 text-info">25%</span></li>
													<li class="p-10 fs-16"> <i class="fa-solid fa-circle me-5 fs-12 text-purple"></i> Close <span class="float-end fw-600 text-purple">20%</span></li>
												</ul>
											</div>
											<div class="col-xl-6 current_ticket">
												<div id="current_tickets"></div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-xxl-8 col-lg-12 col-12">
								<div class="box">
									<div class="d-flex justify-content-between align-items-center box-header b-0 pb-0">
										<h4 class="box-title fw-600">Resent Event List</h4>
										<a href="#" class="text-primary">Read More</a>
									</div>
									<div class="box-body">
										<div class="table-responsive">
										  	<table class="table event-table mb-0">
											  	<tbody>
													<tr>
														<td width="130px;">
															<img src="../../resources/images/gallery/ev-1.png" class="rounded">
														</td>
													  <td width="400px">
													  	<h5 class="mb-5">International meetup Event</h5>
													  	<p class="text-primary mb-5">Medan, USA</p>
													  	<p class="text-fade m-0">Simply dummy text of the printing and typesetting industry.</p>
													  </td>
													  <td width="130px" class="text-center">
													  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
													  		<i class="fa-solid fa-sack-dollar text-primary"></i>
													  	</div>
													  	<p>$124</p>
													  </td>
													  <td width="130px" class="text-center">
													  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
													  		<i class="fa-solid fa-ticket text-primary"></i>
													  	</div>
													  	<p>146 pcs left</p>
													  </td>
													  <td width="140px" class="text-center">
													  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
													  		<i class="fa-regular fa-calendar-check text-primary"></i>
													  	</div>
													  	<p>24 Apr 2024</p>
													  </td>
													</tr>
													<tr>
														<td>
															<img src="../../resources/images/gallery/ev-2.png" class="rounded">
														</td>
													  	<td>
														  	<h5 class="mb-5">Event International online meetup</h5>
														  	<p class="text-primary mb-5">Medan, USA</p>
														  	<p class="text-fade m-0">Simply dummy text of the printing and typesetting industry.</p>
														</td>
														<td width="130px" class="text-center">
														  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
														  		<i class="fa-solid fa-sack-dollar text-primary"></i>
														  	</div>
														  	<p>$124</p>
														</td>
													  	<td width="130px" class="text-center">
														  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
														  		<i class="fa-solid fa-ticket text-primary"></i>
														  	</div>
														  	<p>245 pcs left</p>
														</td>
													 	<td width="140px" class="text-center">
														  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
														  		<i class="fa-regular fa-calendar-check text-primary"></i>
														  	</div>
														  	<p>28 Apr 2024</p>
														</td>
													</tr>
													<tr>
														<td>
															<img src="../../resources/images/gallery/ev-3.png" class="rounded">
														</td>
													  	<td>
														  	<h5 class="mb-5">Event International online meetup</h5>
														  	<p class="text-primary mb-5">Medan, USA</p>
														  	<p class="text-fade m-0">Simply dummy text of the printing and typesetting industry.</p>
														</td>
														<td width="130px" class="text-center">
														  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
														  		<i class="fa-solid fa-sack-dollar text-primary"></i>
														  	</div>
														  	<p>$124</p>
														</td>
													  	<td width="130px" class="text-center">
														  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
														  		<i class="fa-solid fa-ticket text-primary"></i>
														  	</div>
														  	<p>465 pcs left</p>
														</td>
														<td width="130px" class="text-center">
														  	<div class="text-center mb-2 bg-light d-inline-block w-40 h-40 align-content-center rounded-circle">
														  		<i class="fa-regular fa-calendar-check text-primary"></i>
														  	</div>
														  	<p>30 Apr 2024</p>
														</td>
													</tr>
											  	</tbody>
										  	</table>
										</div>
									</div>
								</div>
							</div>	
							<div class="col-xxl-4 col-12">
								<div class="box">
									<div class="box-header pb-0 b-0">
										<h4 class="box-title">Tickets Solved by Agent</h4>
									</div>
									<div class="box-body pt-0">
										<div id="tickets_solved"></div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- /.content -->
				  </div>
			</div>
		  	<!-- /.content-wrapper -->
			<footer class="main-footer">
				<div class="pull-right d-none d-sm-inline-block">
					<ul class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
					  <li class="nav-item">
						<a class="nav-link" href="javascript:void(0)">FAQ</a>
					  </li>
					  <li class="nav-item">
						<a class="nav-link" href="https://themeforest.net/item/novo-admin-project-management-dashboard-template/46592166?s_rank=1" target="_blank">Purchase Now</a>
					  </li>
					</ul>
				</div>
				  &copy; 2024 <a href="https://www.multipurposethemes.com/">Multipurpose Themes</a>. All Rights Reserved.
			</footer>

			<!-- Control Sidebar -->
			<aside class="control-sidebar">
				  
				<div class="rpanel-title"><span class="pull-right btn btn-circle btn-danger"><i class="ion ion-close text-white" data-toggle="control-sidebar"></i></span> </div>  <!-- Create the tabs -->
				<ul class="nav nav-tabs control-sidebar-tabs">
				  <li class="nav-item"><a href="#control-sidebar-home-tab" data-bs-toggle="tab" class="active"><i class="mdi mdi-message-text"></i></a></li>
				  <li class="nav-item"><a href="#control-sidebar-settings-tab" data-bs-toggle="tab"><i class="mdi mdi-playlist-check"></i></a></li>
				</ul>
				<!-- Tab panes -->
				<div class="tab-content">
				  <!-- Home tab content -->
				  <div class="tab-pane active" id="control-sidebar-home-tab">
					  <div class="flexbox">
						<a href="javascript:void(0)" class="text-grey">
							<i class="ti-more"></i>
						</a>    
						<p>Users</p>
						<a href="javascript:void(0)" class="text-end text-grey"><i class="ti-plus"></i></a>
					  </div>
					  <div class="lookup lookup-sm lookup-right d-none d-lg-block">
						<input type="text" name="s" placeholder="Search" class="w-p100">
					  </div>
					  <div class="media-list media-list-hover mt-20">
						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-success" href="#">
							<img src="../../resources/images/avatar/1.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Tyler</strong></a>
							</p>
							<p>Praesent tristique diam...</p>
							  <span>Just now</span>
						  </div>
						</div>

						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-danger" href="#">
							<img src="../../resources/images/avatar/2.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Luke</strong></a>
							</p>
							<p>Cras tempor diam ...</p>
							  <span>33 min ago</span>
						  </div>
						</div>

						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-warning" href="#">
							<img src="../../resources/images/avatar/3.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Evan</strong></a>
							</p>
							<p>In posuere tortor vel...</p>
							  <span>42 min ago</span>
						  </div>
						</div>

						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-primary" href="#">
							<img src="../../resources/images/avatar/4.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Evan</strong></a>
							</p>
							<p>In posuere tortor vel...</p>
							  <span>42 min ago</span>
						  </div>
						</div>          
						
						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-success" href="#">
							<img src="../../resources/images/avatar/1.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Tyler</strong></a>
							</p>
							<p>Praesent tristique diam...</p>
							  <span>Just now</span>
						  </div>
						</div>

						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-danger" href="#">
							<img src="../../resources/images/avatar/2.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Luke</strong></a>
							</p>
							<p>Cras tempor diam ...</p>
							  <span>33 min ago</span>
						  </div>
						</div>

						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-warning" href="#">
							<img src="../../resources/images/avatar/3.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Evan</strong></a>
							</p>
							<p>In posuere tortor vel...</p>
							  <span>42 min ago</span>
						  </div>
						</div>

						<div class="media py-10 px-0">
						  <a class="avatar avatar-lg status-primary" href="#">
							<img src="../../resources/images/avatar/4.jpg" alt="...">
						  </a>
						  <div class="media-body">
							<p class="fs-16">
							  <a class="hover-primary" href="#"><strong>Evan</strong></a>
							</p>
							<p>In posuere tortor vel...</p>
							  <span>42 min ago</span>
						  </div>
						</div>
						  
					  </div>

				  </div>
				  <!-- /.tab-pane -->
				  <!-- Settings tab content -->
				  <div class="tab-pane" id="control-sidebar-settings-tab">
					  <div class="flexbox">
						<a href="javascript:void(0)" class="text-grey">
							<i class="ti-more"></i>
						</a>    
						<p>Todo List</p>
						<a href="javascript:void(0)" class="text-end text-grey"><i class="ti-plus"></i></a>
					  </div>
					<ul class="todo-list mt-20">
						<li class="py-15 px-5 by-1">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_1" class="filled-in">
						  <label for="basic_checkbox_1" class="mb-0 h-15"></label>
						  <!-- todo text -->
						  <span class="text-line">Nulla vitae purus</span>
						  <!-- Emphasis label -->
						  <small class="badge bg-danger"><i class="fa fa-clock-o"></i> 2 mins</small>
						  <!-- General tools such as edit or delete-->
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_2" class="filled-in">
						  <label for="basic_checkbox_2" class="mb-0 h-15"></label>
						  <span class="text-line">Phasellus interdum</span>
						  <small class="badge bg-info"><i class="fa fa-clock-o"></i> 4 hours</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5 by-1">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_3" class="filled-in">
						  <label for="basic_checkbox_3" class="mb-0 h-15"></label>
						  <span class="text-line">Quisque sodales</span>
						  <small class="badge bg-warning"><i class="fa fa-clock-o"></i> 1 day</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_4" class="filled-in">
						  <label for="basic_checkbox_4" class="mb-0 h-15"></label>
						  <span class="text-line">Proin nec mi porta</span>
						  <small class="badge bg-success"><i class="fa fa-clock-o"></i> 3 days</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5 by-1">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_5" class="filled-in">
						  <label for="basic_checkbox_5" class="mb-0 h-15"></label>
						  <span class="text-line">Maecenas scelerisque</span>
						  <small class="badge bg-primary"><i class="fa fa-clock-o"></i> 1 week</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_6" class="filled-in">
						  <label for="basic_checkbox_6" class="mb-0 h-15"></label>
						  <span class="text-line">Vivamus nec orci</span>
						  <small class="badge bg-info"><i class="fa fa-clock-o"></i> 1 month</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5 by-1">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_7" class="filled-in">
						  <label for="basic_checkbox_7" class="mb-0 h-15"></label>
						  <!-- todo text -->
						  <span class="text-line">Nulla vitae purus</span>
						  <!-- Emphasis label -->
						  <small class="badge bg-danger"><i class="fa fa-clock-o"></i> 2 mins</small>
						  <!-- General tools such as edit or delete-->
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_8" class="filled-in">
						  <label for="basic_checkbox_8" class="mb-0 h-15"></label>
						  <span class="text-line">Phasellus interdum</span>
						  <small class="badge bg-info"><i class="fa fa-clock-o"></i> 4 hours</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5 by-1">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_9" class="filled-in">
						  <label for="basic_checkbox_9" class="mb-0 h-15"></label>
						  <span class="text-line">Quisque sodales</span>
						  <small class="badge bg-warning"><i class="fa fa-clock-o"></i> 1 day</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
						<li class="py-15 px-5">
						  <!-- checkbox -->
						  <input type="checkbox" id="basic_checkbox_10" class="filled-in">
						  <label for="basic_checkbox_10" class="mb-0 h-15"></label>
						  <span class="text-line">Proin nec mi porta</span>
						  <small class="badge bg-success"><i class="fa fa-clock-o"></i> 3 days</small>
						  <div class="tools">
							<i class="fa fa-edit"></i>
							<i class="fa fa-trash-o"></i>
						  </div>
						</li>
					  </ul>
				  </div>
				  <!-- /.tab-pane -->
				</div>
			</aside>
			<!-- /.control-sidebar -->
		  
		  	<!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
		  	<div class="control-sidebar-bg"></div>
		</div>
		<!-- ./wrapper -->
		
		<!-- ./side demo panel -->
		<div class="sticky-toolbar">        
			<a href="#" data-bs-toggle="tooltip" data-bs-placement="left" title="Buy Now" class="waves-effect waves-light btn btn-success btn-flat mb-5 btn-sm" target="_blank">
				<span class="icon-Money"><span class="path1"></span><span class="path2"></span></span>
			</a>
			<a href="https://themeforest.net/user/multipurposethemes/portfolio" data-bs-toggle="tooltip" data-bs-placement="left" title="Portfolio" class="waves-effect waves-light btn btn-danger btn-flat mb-5 btn-sm" target="_blank">
				<span class="icon-Image"></span>
			</a>
			<a id="chat-popup" href="#" data-bs-toggle="tooltip" data-bs-placement="left" title="Live Chat" class="waves-effect waves-light btn btn-warning btn-flat btn-sm">
				<span class="icon-Group-chat"><span class="path1"></span><span class="path2"></span></span>
			</a>
		</div>
		<!-- Sidebar -->
			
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
		
		<!-- Page Content overlay -->
		
		
		<!-- Vendor JS -->
		<script src="../../resources/assets/js/vendors.min.js"></script>
		<script src="../../resources/assets/js/pages/chat-popup.js"></script>
		<script src="../../resources/assets/icons/feather-icons/feather.min.js"></script>
	  	<script src="../../resources/assets/vendor_components/jquery-knob/js/jquery.knob.js"></script>
		<script src="../../resources/assets/vendor_components/raphael/raphael.min.js"></script>
		<script src="../../resources/assets/vendor_components/morris.js/morris.min.js"></script>
		<script src="../../resources/assets/vendor_components/apexcharts-bundle/dist/apexcharts.js"></script>

		<script src="../../resources/assets/vendor_components/jquery-ui/jquery-ui.min.js"></script>
	    <script src="../../resources/assets/vendor_components/perfect-scrollbar-master/perfect-scrollbar.jquery.min.js"></script>
		<script src="../../resources/assets/vendor_components/fullcalendar/lib/moment.min.js"></script>
		<script src="../../resources/assets/vendor_components/fullcalendar/fullcalendar.min.js"></script>
		<script src="../../resources/assets/vendor_components/c3/d3.min.js"></script>
    	<script src="../../resources/assets/vendor_components/c3/c3.min.js"></script>

    	<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
		
		<!-- Etikto Admin App -->
		<script src="../../resources/assets/js/template.js"></script>
		<script src="../../resources/assets/js/pages/dashboard4.js"></script>
		<script src="../../resources/assets/js/pages/calendar.js"></script>
		
	</body>
</html>
