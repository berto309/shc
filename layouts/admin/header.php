
		  	<header class="main-header">
				<div class="d-flex align-items-center logo-box justify-content-start">
					<a href="#" class="waves-effect waves-light nav-link d-none d-md-inline-block mx-10 push-btn bg-transparent" data-toggle="push-menu" role="button">
						<span class="icon-Align-left"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span>
					</a>    
					<!-- Logo -->
					<a href="#" class="logo">
					  	<!-- logo-->
					  	<div class="logo-lg">
						  	<span class="light-logo"><img src="./../../resources/images/shc.png-removebg-preview-1.png" alt="logo"></span>
						  	<span class="dark-logo"><img src="./../../resources/images/shc.png-removebg-preview-1.png" alt="logo"></span>
					  	</div>
					</a>    
				</div>  
				<!-- Header Navbar -->
				<nav class="navbar navbar-static-top">
				  	<!-- Sidebar toggle button-->
				  	<div class="app-menu">
						<ul class="header-megamenu nav">
							<li class="btn-group nav-item d-md-none">
								<a href="#" class="waves-effect waves-light nav-link push-btn" data-toggle="push-menu" role="button">
									<span class="icon-Align-left"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span>
								</a>
							</li>
							<li class="btn-group nav-item d-none d-xl-inline-block">
								<h4>Office Automation System</h4>
							</li>
						</ul> 
				  	</div>
					
					<div class="navbar-custom-menu r-side">
						<ul class="nav navbar-nav"> 
							<li class="btn-group nav-item d-lg-inline-flex d-none">
								<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen" title="Full Screen">
									<i class="icon-Expand-arrows"><span class="path1"></span><span class="path2"></span></i>
								</a>
							</li>
						  <!-- Notifications -->
						  <li class="dropdown notifications-menu">
							<a href="#" class="waves-effect waves-light dropdown-toggle" data-bs-toggle="dropdown" title="Notifications">
							  <i class="icon-Notifications"><span class="path1"></span><span class="path2"></span></i>
							</a>
							<ul class="dropdown-menu animated bounceIn">

							  <li class="header">
								<div class="p-20">
									<div class="flexbox">
										<div>
											<h4 class="mb-0 mt-0">Notifications</h4>
										</div>
										<!-- <div>
											<a href="#" class="text-danger">Clear All</a>
										</div> -->
									</div>
								</div>
							  </li>

							  <li>
								<!-- inner menu: contains the actual data -->
								<ul class="menu sm-scrol">
								  <li>
									<a href="#">
									  <i class="fa fa-shopping-cart text-success"></i> Consent to Gift and work on it ASAP
									</a>
								  </li>
								</ul>
							  </li>
							  <li class="footer">
								  <a href="#">View all</a>
							  </li>
							</ul>
						  </li> 
						  
						  <!-- User Account-->
						  <li class="dropdown user user-menu">
							<a href="#" class="waves-effect waves-light dropdown-toggle" data-bs-toggle="dropdown" title="User">
								<i class="icon-User"><span class="path1"></span><span class="path2"></span></i>
							</a>
							<ul class="dropdown-menu animated flipInX">
							  <li class="user-body">
								 <a class="dropdown-item" href="../settings/profile.php"><i class="ti-user text-muted me-2" style="color: black;"></i>
								 	<?= $login_session ?></a>
								 <a class="dropdown-item" href="../settings/change-password.php"><i class="ti-settings text-muted me-2"></i> Change Password</a>
								 <div class="dropdown-divider"></div>
								 <a class="dropdown-item" href="./../../includes/links/logout.php"><i class="ti-lock text-muted me-2"></i> Logout</a>
							  </li>
							</ul>
						  </li>				
						</ul>
					</div>
				</nav>
		  	</header>