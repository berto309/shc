<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
$title = 'Profile - SHC Office Automation System'; // title in <head></head> tag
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
									<a class="nav-link" href="../dashboards/admin_dashboard.php">Dashboard</a>
								  </li>
								  <li class="nav-item">
									<a class="nav-link">Profile</a>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>Profile</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box" x-data="myprofile">
                                <form class="form" action="./../../includes/sys-admin/profile/updateProfile.php"  method="post">
							  <div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-user me-15"></i>Personal Info</h4>
								<hr class="my-15">
								<div class="row">
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="first_name"  class="form-label">First Name <span class="text-danger">*</span></label>
									  <input type="text"  id="first_name" name="first_name"  value="<?= old('first_name', $login_firstName) ?>" required  autofocus autocomplete="off" class="form-control" placeholder="First Name">
									  <?= error('first_name') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="last_name"  class="form-label">Last Name <span class="text-danger">*</span></label>
									  <input type="text"  id="last_name" name="last_name"  value="<?= old('last_name', $login_lastName) ?>" required  autofocus autocomplete="off" class="form-control" placeholder="Last Name">
									  <?= error('last_name') ?>
									</div>
								  </div>
								  <div class="col-md-4">
									<div class="form-group">
									  <label  for="other_names"  class="form-label">Other Names</label>
									  <input type="text"  id="other_names" name="other_names"  value="<?= old('other_names', $login_otherNames) ?>"   autofocus autocomplete="off" class="form-control" placeholder="Other Names">
									  <?= error('other_names') ?>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="email"  class="form-label">E-mail <span class="text-danger">*</span></label>
									  <input type="text" type="email" id="email" name="email"  value="<?= old('email', $login_email) ?>" required  autofocus autocomplete="off" class="form-control" placeholder="E-mail">
									  <?= error('email') ?>
									</div>
								  </div>
								  <div class="col-md-6">
									<div class="form-group">
									  <label  for="phone"  class="form-label">Phone <span class="text-danger">*</span></label>
									  <input type="tel" type="phone" id="phone" x-ref="phoneInput" id="phone"  @input="validatePhoneNumber" name="phone"  value="<?= old('phone') ?>" required   class="form-control">
									  <input type="hidden" name="phone" x-model="phoneNumber" />
									  <input type="hidden" name="country_code" x-model="countryCode" />
									  <p class='text-danger mt-1' x-text="errorMessage"></p>
									  <?= error('phone') ?>
                                      <?= error('country_code') ?>
									</div>
								  </div>	
                                  <div class="col-md-6">
									<div class="form-group">
									  <label  for="username"  class="form-label">Username </label>
									  <p><?= $login_session ?></p>
									</div>
								  </div>
                                  <div class="col-md-6">
									<div class="form-group">
									  <label  for="role"  class="form-label">Role </label>
									  <p><?= $login_roleName ?></p>
									</div>
								  </div>	 
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<div class="d-flex justify-content-end">
                                <a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1">
								  Cancel
								</a>
								<button type="submit" class="btn btn-primary" :class="{'opacity50' : disableButton }"  :disabled="errorMessage.length > 0 || disableButton">
                                    Submit
                                </button>
                                </div>
							</div>
						</form>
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
	
	  <!-- /.modal -->
		
		<!-- Page Content overlay -->
	    <?php include '../../layouts/admin/scripts-new.php' ?>
		<script src="./../../resources/js/choices.min.js"></script>
		<script src="../../resources/js/int-tel-input.min.js"></script>

        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('myprofile', () => ({
                                disableButton: false,
                                phoneNumber: '<?= old('phone', $login_phone) ?>',
                                countryCode: '',
                                responseMessage: '',
                                errorMessage: '',
                                iti: null,
                                init() {
                                    this.iti = intlTelInput(this.$refs.phoneInput, {
                                        utilsScript: `./../../resources/js/utils.js`,
                                        initialCountry: 'gh',
                                         nationalMode: true,
                                       
                                    });

                                     // Set initial phone number after initializing intlTelInput
                                    
                                       
                                  
                                    this.countryCode = '<?= old('country_code', $login_country_code) ?>'
                                        this.iti.setNumber(this.phoneNumber);
              
                                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                                        this.validatePhoneNumber();

                                        const countryData = this.iti.getSelectedCountryData();
                                        this.countryCode  = countryData.iso2;
                            
                                    });



                                },
                                  validatePhoneNumber() {
                                        const countryData = this.iti.getSelectedCountryData();
                                        if (this.iti.isValidNumber() && countryData && countryData.dialCode) {
                                        
                                            this.phoneNumber =  this.iti.getNumber()


                                            this.errorMessage = '';
                                        
                                        } else {
                                    
                                    
                                           let errorMaps = [
                                            'Invalid number',
                                            'Invalid country code',
                                            'Too short', 
                                            'Too long',
                                            'Invalid number'
                                        ];
                                        const errorCode = this.iti.getValidationError()
                                        this.phoneNumber = '';
                                        this.errorMessage = errorMaps[errorCode] || 'Invalid number'
                                        
                                        }

                                               
                                        if (countryData && countryData.dialCode) {
                                        
                                            if(countryData.iso2 === 'gh') {
                                                const dialCode = countryData.dialCode;
                                                this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(countryData.dialCode, '0')
                                               
                                            }
                                          
                                        }
                                    },
                              
                                handleSubmit(event) {
                                    if (!this.iti.isValidNumber()) {
                                        event.preventDefault();
                                        alert('Invalid phone number.');
                                    }
                                }
                        }))
            })
        </script>
		
	</body>
</html>
