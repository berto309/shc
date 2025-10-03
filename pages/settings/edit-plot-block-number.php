<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/block-numbers/showPlotBlockNumber.php'; // get  plot block number
$title = 'Edit Estate Plot/Blockk Number - SHC Office Automation System'; // title in <head></head> tag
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
									<div class="nav-link">Settings</div>
								  </li>
								  <li class="nav-item">
									<div class="nav-link">Estate Plot Block Number</div>
								  </li>
								</ul>
							</div>
							<div class="col-xl-12 col-12">
								<div class="box box-body">
								  <h4>
									<span class="text-uppercase">
										<b>Estate plt/blk number</b>
									</span>
								  </h6>
								</div>
							</div>

							<div class="col-12">
								<div class="box" x-data="pltblkedit">
                                <form class="form" method="post" id="saveForm"  action="./../../includes/sys-admin/estate/block-numbers/updatePlotBlockNumber.php?id=<?= $plotBlKNumber['id'] ?>">
							  <div class="box-body">
								<h4 class="box-title text-info mb-0"><i class="ti-home me-15"></i>Estate Plt/Blk Info</h4>
								<hr class="my-15">
								<div class="row">
                                <div class="col-md-12">
                                        <div class="form-group">
                                        <label  for="estate-select"  class="form-label">Estate Name/Location <span class="text-danger">*</span></label>
                                        <select id="estate-select" name="estate_code_id" class=" form-control" required>
                                            <option value="">Select</option>
                                        </select>
                                        <?= error('estate_code_id') ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                        <label  for="plot_num"  class="form-label">Plot Number<span class="text-danger">*</span></label>
                                        <input type="text"  id="plot_num" name="plot_num" value="<?= old('plot_num', $plotBlKNumber['plot_num']) ?>" autocomplete="off"  class="form-control" placeholder="Enter Plot number">
                                        <?= error('plot_num') ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                        <label  for="block_num"  class="form-label">Block Number <span class="text-danger">*</span></label>
                                        <input type="text"  id="block_num" name="block_num"  value="<?= old('block_num', $plotBlKNumber['block_num']) ?>" autocomplete="off"  class="form-control" placeholder="Enter Block number">
                                        <?= error('block_num') ?>
                                        </div>
                                    </div>
								</div>
							</div>
							<!-- /.box-body -->
							<div class="box-footer">
								<a href="javascript:history.go(-1)" type="button" class="btn btn-warning me-1">
								  Cancel
								</a>
								<button type="submit"  id="saveBtn"  class="btn btn-primary">Save</button>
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
	  <script>
       
			let form = document.querySelector('#saveForm')

			form.addEventListener('submit', function(){
		
				document.querySelector('#saveBtn').disabled = true
				document.querySelector('#saveBtn').innerHTML = 'Processing...'
				document.querySelector('#saveBtn').classList.add('opacity-50')
		
			})

		</script>
		<!-- Page Content overlay -->
	    <?php include '../../layouts/admin/scripts-new.php' ?>
		<script src="./../../resources/js/choices.min.js"></script>
        <script>
            document.addEventListener('alpine:init', () => {
    Alpine.data('pltblkedit', () => ({
        init() {
       const self = this;


       const estateSelect = new Choices('#estate-select', {
                   removeItemButton: true,
                   searchResultLimit: 10,
                   renderChoiceLimit: 10,
                   duplicateItemsAllowed: false,
                   noResultsText: 'No results found',
                   noChoicesText: 'No choices to choose from',
                   itemSelectText: 'Select',
                   searchPlaceholderValue: 'Search for estate location',
                   placeholder: true,
                   placeholderValue: 'Select', 
                   shouldSort: false,
                   searchFloor: 1,
                   allowHTML: true
       });

      
       

          
        fetch('../../includes/sys-admin/estate/api/getEstateCodesApi.php')
       .then(response => response.json())
       .then(data => {          

           data.data.forEach(est => {
               estateSelect.setChoices([{ value: est.id, label: est.name }], 'value', 'label', false);
           });

           estateSelect.setChoiceByValue(<?= $plotBlKNumber['estate_code_id'] ?>)
       })
       .catch(error => {
           console.log(error)
       });

   
    

       }
       }))
})
        </script>
		
	</body>
</html>
