<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/block-numbers/getPlotBlockNumbers.php'; // get plot/block numbers
require_once '../../includes/sys-admin/regions/getRegions.php'; // get regions
$title = 'Estate Plot/Block Numbers - SHC Office Automation System'; // title in <head></head> tag
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../../layouts/admin/head-new.php'; // sidebar content ?>

<body class="hold-transition light-skin sidebar-mini theme-primary fixed">

    <div class="wrapper">
        <div id="loader"></div>
        <?php include '../../layouts/admin/header.php'; // sidebar content ?>
        <?php include '../../layouts/admin/sidebar-new.php'; // sidebar content ?>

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
                            <ul
                                class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
                                <li class="nav-item">
                                    <a class="nav-link" href="./../dashboards/admin_dashboard.php">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link">Settings</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Estate Plot/Block Numbers</div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Estate Plot/Block Numbers</b>
                                    </span>
                                </h4>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">

                                    <butto data-bs-toggle="modal" id="locbtn" data-bs-target=".newestate"
                                        type="button" class="btn btn-primary btn-md btn-bold col-2 float-end">
                                        Create Plot/Block Numbers
                                    </butto>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">

                                    <div class="table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Estate Name</th>
                                                    <th>Plot Number </th>
                                                    <th>Block Number</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($plotBlKNumbers as $plt):?>
                                                <tr>
                                                    <td><?= $plt['estate_name'] ?></td>
                                                    <td><?= $plt['plot_num'] ?></td>
                                                    <td><?= $plt['block_num'] ?></td>
                                                    <td>
                                                        <a href="../settings/edit-plot-block-number.php?id=<?= $plt['id'] ?>"
                                                            class="btn btn-warning-light btn-sm" title="View"><i
                                                                class="fa fa-pencil"></i></a>
                                                        <button title="Delete" role="button"
                                                            onclick="delEstPlkBlk('<?= $plt['id'] ?>')"
                                                            id="del<?= $plt['id'] ?>"
                                                            data-name="<?= $plt['estate_name'] ?>"
                                                            class="btn btn-danger-light btn-sm"
                                                            data-id="<?= $plt['id'] ?>" data-bs-toggle="modal"
                                                            data-bs-target=".delestate">
                                                            <i class="fa fa-trash-o"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach;?>
                                            </tbody>
                                        </table>




                                        <!-- Create plot block -->
                                        <div class="modal fade newestate" tabindex="-1" id="newloc" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
                                                    </div>
                                                    <div class="modal-body" x-data="pltblk">
                                                        <form class="form" method="post"
                                                            action="./../../includes/sys-admin/estate/block-numbers/createPlotBlockNumber.php">
                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="fa fa-home me-15"></i> <b>Create Estate
                                                                        PLT/BLK number</b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="estate-select"
                                                                                class="form-label">Estate Name/Location
                                                                                <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select id="estate-select"
                                                                                name="estate_code_id"
                                                                                class=" form-control" required>
                                                                                <option value="">Select</option>
                                                                            </select>
                                                                            <?= createModalError('estate_code_id') ?>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="name"
                                                                                class="form-label">Plot Number<span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="name"
                                                                                name="plot_num"
                                                                                value="<?= old('plot_num') ?>" required
                                                                                autofocus autocomplete="off"
                                                                                class="form-control"
                                                                                placeholder="Enter Plot number">
                                                                            <?= createModalError('plot_num') ?>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="code"
                                                                                class="form-label">Block Number <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" id="code"
                                                                                name="block_num"
                                                                                value="<?= old('block_num') ?>"
                                                                                required autocomplete="off"
                                                                                class="form-control"
                                                                                placeholder="Enter Block number">
                                                                            <?= createModalError('block_num') ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right" style="width: 100%;">
                                                                <button type="button"
                                                                    class="btn btn-warning-light float-end"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </button>
                                                                <button type="submit"
                                                                    class="btn btn-primary float-end"
                                                                    style="margin-right: 8px;">Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>



                                        <!-- Delete location -->
                                        <div class="modal fade delestate" id="del" tabindex="-1"
                                            role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form class="form" method="post" id="delestform"
                                                            action="">
                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="fa fa-trash-o me-15"></i> <b>Delete <span
                                                                            id="del_est_name"></span></b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <p>This action can't be reverted.</p>
                                                                </div>
                                                            </div>
                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right">
                                                                <a type="button" class="btn btn-danger-light me-1"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </a>
                                                                <input type="submit" class="btn btn-danger"
                                                                    value="Yes, Delete" />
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
        <?php include '../../layouts/admin/footer.php'; ?>

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->



    <!-- Specific javascript files for this page will be here -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="../../resources/js/components/pltblk.js"></script>


    <script>
       
				document.addEventListener('DOMContentLoaded', function() {

					const error = document.querySelectorAll('#' + <?= CREATE_MODAL_ERROR_ID ?>)
			
					if(error.length > 0) {

						window.onload = () => {
						 $('#newloc').modal('show');
						  }
					}
				})

	
        function saveEstPltBlk(id) {
            let element = '#edit' + id
            let item = document.querySelector(element);

            let editPlt = document.querySelector('#editplot')
            let editBlk = document.querySelector('#editblock')


            editPlt.value = item.dataset.plot_num
            editBlk.value = item.dataset.blk_num



            document.querySelector('#est_name').innerHTML = item.dataset.name;
            document.querySelector('#saveest').setAttribute('action',
                '../../includes/sys-admin/estate/estate-codes/updatePlotBlockNumber.php?id=' + item.dataset.id);

            const event = new CustomEvent('estate', {
                detail: item.dataset.estate_code_id
            })
            window.dispatchEvent(event)
        }


        function delEstPlkBlk(id) {
            let element = '#del' + id
            let item = document.querySelector(element);
            document.querySelector('#del_est_name').innerHTML = item.dataset.name;
            console.log(item.dataset.name);
            document.querySelector('#delestform').setAttribute('action',
                '../../includes/sys-admin/estate/estate-codes/deletePlotBlockNumber.php?id=' + item.dataset.id);
        }
    </script>







</body>

</html>
