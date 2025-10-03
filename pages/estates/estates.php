<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // Includes Date
require_once '../../includes/sys-admin/estate/getEstates.php';
$title = 'Estates - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link">Estates Management</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Estates</div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>All Estates</b>
                                    </span>
                                </h4>
                            </div>
                        </div>

                        <div class="col-xl-8 col-12">
                            <div class="box box-body">
                                <h6>
                                    <span class="text-uppercase">Active Estates</span>
                                </h6>
                                <br>
                                <p class="fs-26"><?= $estateCount['active_count'] ?></p>

                                <div class="progress progress-xxs mt-0 mb-10">
                                    <div class="progress-bar bg-danger" role="progressbar"
                                        style="width: 0%; height: 4px;" aria-valuenow="35" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <div class="fs-12"><i class="ion-arrow-graph-down-right text-success me-1"></i> Estates
                                    available and active</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <!-- <h4 class="box-title">Visa Applications</h4> -->
                                    <?php if(can(CREATE_ESTATE_PROPERTY)): ?>
                                    <div class="d-flex align-items-center justify-content-end">
                                        <button class="me-2 btn btn-primary btn-md btn-bold col-2 float-end"
                                            data-bs-toggle="modal" data-bs-target=".import_data">
                                            Import Data
                                        </button>
                                        <a class="btn btn-primary btn-md btn-bold col-2 float-end"
                                            href="../estates/create-estate.php">
                                            Create New Estate
                                        </a>
                                    </div>
                                    <?php endif ?>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body" x-data="estates">

                                    <div class="table-responsive">
                                        <table id="estaccs" class="table table-bordered table-striped">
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
                                                    <?php if(can(VIEW_ESTATE_PROPERTY)): ?>
                                                    <td style="white-space: nowrap;"><a
                                                            href="./view-estate.php?id=<?= $est['account_no'] ?>"
                                                            class="text-primary"><?= $est['account_no'] ?></a></td>
                                                    <?php else: ?>
                                                    <td style="white-space: nowrap;"><?= $est['account_no'] ?></td>
                                                    <?php endif ?>
                                                    <td style="white-space: nowrap;"><?= $est['estate_name'] ?></td>
                                                    <td style="white-space: nowrap;">
                                                        <?= $est['owner_title'] . ' ' . $est['first_name'] . ' ' . $est['other_names'] . ' ' . $est['last_name'] ?>
                                                    </td>

                                                    <td style="white-space: nowrap;">
                                                        <span
                                                            class="badge <?php if ($est['account_status'] === ACTIVE) {
                                                                // code...
                                                                echo 'badge-success';
                                                            } elseif ($est['account_status'] === 'Inactive') {
                                                                // code...
                                                                echo 'badge-primary';
                                                            } elseif ($est['account_status'] === 'Pending') {
                                                                // code...
                                                                echo 'badge-danger';
                                                            } else {
                                                                echo 'badge-dark';
                                                            }
                                                            ?>"><?= $est['account_status'] ?></span>
                                                    </td>
                                                    <td style="white-space: nowrap;"><?= $est['estate_address'] ?></td>
                                                    <td style="white-space: nowrap;"><?= $est['phone'] ?></td>
                                                    <td style="white-space: nowrap;"><?= $est['created_by'] ?></td>
                                                    <td>
                                                        <?php if(is_null($est['media'])): ?>
                                                        <button title="View Picture" id="nopic<?= $est['account_no'] ?>"
                                                            onclick="let item = document.querySelector('#nopic<?= $est['account_no'] ?>'); document.querySelector('#nopicname').innerHTML = item.dataset.picture"
                                                            class="btn btn-primary-light btn-sm"
                                                            data-picture="<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>"
                                                            data-bs-toggle="modal" data-bs-target=".nopicture">
                                                            <i class="fa fa-image"></i>
                                                        </button>
                                                        <?php else: ?>
                                                        <button title="View Picture" id="pic<?= $est['account_no'] ?>"
                                                            onclick="let item = document.querySelector('#pic<?= $est['account_no'] ?>'); document.querySelector('#image').setAttribute('src', item.dataset.img);  document.querySelector('#picname').innerHTML = '<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>'"
                                                            data-img="<?= '../../media/' . PROPERTY_IMAGES . '/' . $est['media'] ?>"
                                                            class="btn btn-primary-light btn-sm" data-bs-toggle="modal"
                                                            data-bs-target=".showpicture">
                                                            <i class="fa fa-image"></i>
                                                        </button>
                                                        <?php endif ?>

                                                        <?php if(can(GENERATE_SINGLE_BILL)): ?>
                                                        <button title="Generate Single Bill"
                                                            id="bill<?= $est['account_no'] ?>"
                                                            data-est="<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>"
                                                            role="button"
                                                            onclick="let item = document.querySelector('#bill<?= $est['account_no'] ?>');
														 document.querySelector('#billest_name').innerHTML = item.dataset.est;
														  let client = document.querySelector('#client_id');  client.setAttribute('value', '<?= $est['owner'] ?>');  let estate = document.querySelector('#estate_id'); estate.setAttribute('value', '<?= $est['id'] ?>')"
                                                            class="btn btn-success-light btn-sm"
                                                            data-est="<?= $est['id'] ?>" data-bs-toggle="modal"
                                                            data-bs-target=".visa_type_input">
                                                            <i class="fa fa-file-text"></i>
                                                        </button>
                                                        <?php endif ?>

                                                        <?php if(can(DELETE_ESTATE_PROPERTY)): ?>
                                                        <button title="Delete" role="button"
                                                            onclick="let item = document.querySelector('#del<?= $est['account_no'] ?>');  document.querySelector('#destate').innerHTML = '<?= $est['account_no'] ?> - <?= $est['estate_name'] ?>'; document.querySelector('#delestform').setAttribute('action', '../../includes/sys-admin/estate/deleteEstate.php?id=<?= $est['id'] ?>');"
                                                            id="del<?= $est['id'] ?>"
                                                            @click="deleteEstate(<?= $est['id'] ?>)"
                                                            data-estnam="<?= $est['estate_name'] ?>"
                                                            data-acc="<?= $est['account_no'] ?>"
                                                            class="btn btn-danger-light btn-sm"
                                                            data-est="<?= $est['id'] ?>" data-bs-toggle="modal"
                                                            data-bs-target=".delestate">
                                                            <i class="fa fa-trash-o"></i>
                                                        </button>
                                                        <?php endif ?>

                                                    </td>
                                                </tr>
                                                <?php endforeach;?>
                                            </tbody>
                                        </table>

                                        <div class="modal fade showpicture" tabindex="-1" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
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
                                                            <div
                                                                class="d-flex justify-content-center align-items-center">
                                                                <!-- <img :src="imageUrl" alt="user" style="width: 384px; height:384px;" class="bbsr-0 bber-0"> -->
                                                                <img id="image" src="" alt="user"
                                                                    style="width: 384px; height:384px;"
                                                                    class="bbsr-0 bber-0">
                                                            </div>
                                                        </div>
                                                        <!-- /.box-body -->
                                                        <div class="box-footer pull-right w-100">
                                                            <a type="button"
                                                                class="btn btn-danger-light me-1  pull-right"
                                                                data-bs-dismiss="modal" aria-label="Close">
                                                                Close
                                                            </a>

                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>



                                        <div class="modal fade nopicture" tabindex="-1" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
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
                                                            <a type="button" class="btn btn-danger-light me-1"
                                                                data-bs-dismiss="modal" aria-label="Close">
                                                                Close
                                                            </a>

                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>

                                        <div class="modal fade delestate" tabindex="-1" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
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
                                                                            id="destate"></span></b>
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


                                        <div class="modal fade visa_type_input" tabindex="-1" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
                                                    </div>
                                                    <div class="modal-body" x-data="{ disableButton: false }">
                                                        <form class="form" id="genbillform"
                                                            @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }"
                                                            method="post"
                                                            action="../../includes/sys-admin/billings/generateBill.php">
                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="ti-file me-15"></i> <b>Generate Single
                                                                        Bill for
                                                                        <span id="billest_name"></span>
                                                                    </b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="year_type"
                                                                                class="form-label">Bill Year Type <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select @change="yearTypeSelected"
                                                                                class="form-select" name="year_type"
                                                                                id="year_type" required>
                                                                                <option value="">Select</option>
                                                                                <option value="<?= SINGLE_YEAR ?>">
                                                                                    <?= SINGLE_YEAR ?></option>
                                                                                <option value="<?= YEAR_RANGE ?>">
                                                                                    <?= YEAR_RANGE ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="singleYearSelected">
                                                                        <div class="form-group">
                                                                            <label for="year"
                                                                                class="form-label">Bill Year <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select" name="year"
                                                                                id="year"
                                                                                :required="singleYearSelected">
                                                                                <option value="">Select</option>
                                                                                <?php generateBillYearRangeYears(); ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="bill-select"
                                                                                class="form-label">Bill Type <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select"
                                                                                name="bill_type" id="bill-select"
                                                                                required>
                                                                                <option value="">Select</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="yearRangeSelected">
                                                                        <div class="form-group">
                                                                            <label for="year_from"
                                                                                class="form-label">Bill Year From <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select"
                                                                                name="year_from" x-model="year_from"
                                                                                id="year_from"
                                                                                :required="yearRangeSelected">
                                                                                <option value="">Select</option>
                                                                                <?php generateBillYearRangeYears(); ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="yearRangeSelected">
                                                                        <div class="form-group">
                                                                            <label for="year_to"
                                                                                class="form-label">Bill Year To <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select" name="year_to"
                                                                                x-model="year_to" id="year_to"
                                                                                :required="yearRangeSelected">
                                                                                <option value="">Select</option>
                                                                                <?php generateBillYearRangeYears(); ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6" x-show="yearRangeSelected">
                                                                        <div class="form-group">
                                                                            <label for="bill-select"
                                                                                class="form-label">Billing Type <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select"
                                                                                @change="billingTypeSelected"
                                                                                name="billing_type" id="billing_type"
                                                                                x-model="billing_type"
                                                                                :required="yearRangeSelected" required>
                                                                                <option value="">Select</option>
                                                                                <option value="<?= NORMAL_BILL ?>">
                                                                                    <?= NORMAL_BILL ?></option>
                                                                                <option value="<?= FIXED_BILL ?>">
                                                                                    <?= FIXED_BILL ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6"
                                                                        x-show="yearRangeSelected && billing_type === '<?= FIXED_BILL ?>'">
                                                                        <div class="form-group">
                                                                            <label for="bill_amount"
                                                                                class="form-label">Bill Amount (GHS)
                                                                                <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="number" name="bill_amount"
                                                                                class="form-control"
                                                                                x-model="bill_amount" id="bill_amount"
                                                                                placeholder="Enter bill amount"
                                                                                :required="yearRangeSelected &&
                                                                                    billing_type === '<?= FIXED_BILL ?>'" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <input type="hidden" name="client_id" id="client_id"
                                                                value="" />
                                                            <input type="hidden" name="estate_id" id="estate_id"
                                                                value="" />
                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right">
                                                                <a type="button" class="btn btn-danger-light me-1"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </a>

                                                                <button type="submit" :disable="disableButton"
                                                                    :class="{ 'opacity50': disableButton }"
                                                                    class="btn btn-primary">Generate Bill </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Import data -->
                                        <div class="modal fade import_data" tabindex="-1" role="dialog"
                                            aria-labelledby="myLargeModalLabel" aria-hidden="true"
                                            style="display: none;">
                                            <div class="modal-dialog modal-xl">
                                                <div class="modal-content" style="border-radius: 10px;">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myLargeModalLabel"></h4>
                                                        <a type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></a>
                                                    </div>
                                                    <div class="modal-body" x-data="{
                                                        disableButton: false,
                                                        csvFile: '',
                                                        errMsg: '',
                                                        successMsg: '',
                                                        errors: [],
                                                        tempBtnDisabled: false,
                                                        uploading: false,
                                                        onFileChange(event) {
                                                    
                                                            this.csvFile = event.target.files[0];
                                                        },
                                                    
                                                        removeUploadedFile() {
                                                            this.$refs.fileInput.value = '';
                                                            this.csvFile = '';
                                                        },
                                                    
                                                        async downloadCSVTemplate() {
                                                            this.tempBtnDisabled = true
                                                    
                                                            await fetch('../../includes/sys-admin/estate/downloadEstateCSVTemplate.php')
                                                                .then(response => {
                                                                    if (!response.ok) throw new Error('Failed to fetch file.');
                                                                    return response.blob();
                                                                })
                                                                .then(blob => {
                                                                    const url = URL.createObjectURL(blob);
                                                                    const a = document.createElement('a');
                                                                    a.href = url;
                                                                    a.download = '<?= ESTATES_CSV_TEMPLATE ?>';
                                                                    document.body.appendChild(a);
                                                                    a.click();
                                                                    a.remove();
                                                                    URL.revokeObjectURL(url);
                                                                })
                                                                .catch(error => {
                                                                    alert(error.message)
                                                                })
                                                                .finally(() => this.tempBtnDisabled = false);
                                                        },
                                                    
                                                        async importEstateCSV() {

                                                            this.uploading = true
                                                            this.errMsg = ''
                                                            this.successMsg = ''
                                                            this.errors = []

                                                             let formData = new FormData();
                                                             console.log(this.csvFile);
                                                             formData.append('file', this.csvFile);

                                                    
                                                            await fetch('../../includes/sys-admin/estate/importEstateCSV.php', {
                                                                    method: 'POST',
                                                                    headers: {
                                                                        'Accept': 'application/json'
                                                                    },
                                                                    body: formData
                                                                })
                                                                .then(response => response.json())
                                                                .then(data => {
                                                    
                                                                    if (data.success) {
                                                    
                                                                       
                                                                       this.successMsg = data.message 
                                                                       this.csvFile = '',

                                                                       setTimeout(() => window.location.reload(), 3000)
                                                    
                                                                    } else {
                                                                       this.errMsg = data.error
                                                                       
                                                                       this.errors = data.errors
                                                    
                                                                    }
                                                                })
                                                                .catch(error => {
                                                                    console.log(error)
                                                                    console.error('Error:', error)
                                                                })
                                                                .finally(() => this.uploading = false);
                                                        }
                                                    }">
                                                        <form class="form" id="importCsvTemplate"
                                                            @submit.prevent="importEstateCSV">
                                                            <div class="box-body">
                                                                <h4 class="box-title text-dark text-uppercase mb-0">
                                                                    <i class="ti-import me-15"></i> <b>Import Estate
                                                                        Data</span>
                                                                    </b>
                                                                </h4>
                                                                <hr class="my-15">

                                                                <div class="row">
                                                                    <div class="text-center mb-3">
                                                                        <p>Click <a type="button" class="link-fx"
                                                                                :disabled="tempBtnDisabled"
                                                                                :class="{ 'opacity50': tempBtnDisabled }"
                                                                                @click.prevent="downloadCSVTemplate"><i
                                                                                    class="fas fa-download"></i></a>
                                                                            to download the <b
                                                                                class="text-primary">estates_import.csv</b>
                                                                            template file.
                                                                        </p>
                                                                    </div>

                                                                    <details class="mb-2">
                                                                        <summary class="instructions-accordion">
                                                                            Instructions</summary>

                                                                        <div class="instructions-accordionDrop">
                                                                            <ol
                                                                                class="number-circle-list number-circle-list--secondary-color">
                                                                               <li
                                                                                    class="number-circle-list--list-item"
                                                                                    style="margin-bottom: 10px; margin-top: 10px;">
                                                                                    Please ensure all <b>Property classes</b>  entered on the template already exist in the system before the continuing this process.
                                                                                    <p> Go to <a href="./../settings/property-classes.php" target="_blank">Settings => Property Classes => Create Prop Class</a> to add to property classes.</p>
                                                                                </li>
                                                                               <li
                                                                                    class="number-circle-list--list-item"
                                                                                    style="margin-bottom: 10px; margin-top: 10px;">
                                                                                    Please ensure all <b>Regions</b>  entered on the template already exist in the system before the continuing this process. 
                                                                                    <p>Go to <a href="./../settings/regions.php" target="_blank">Settings => Property Classes => Create Region</a> to add to regions.</p>
                                                                                </li>
                                                                               <li
                                                                                    class="number-circle-list--list-item"
                                                                                    style="margin-bottom: 10px; margin-top: 10px;">
                                                                                    Please ensure all <b>Estate Locations</b>  entered on the template already exist in the system before the continuing this process. 
                                                                                    <p>Go to <a href="./../settings/estate-locations.php" target="_blank">Settings => Property Classes => Create Location</a> to add to estate locations.</p>
                                                                                </li>
                                                                      
                                                                            
                                                                                <li class="number-circle-list--list-item"
                                                                                    style="margin-bottom: 10px; margin-top: 10px;">
                                                                                    Column requirements for <b
                                                                                        class="text-primary"><?= ESTATES_CSV_TEMPLATE ?></b>
                                                                                    template.
                                                                                    <table class="table">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>Column Name</th>
                                                                                                <th>Required(Default/Optional)
                                                                                                </th>
                                                                                                <th>Instruction</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td>Title</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <p>Values: Mr, Mrs, Miss, Dr, Prof, Rev etc</p>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>First_Name</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes
                                                                                                        </span>
                                                                                                </td>
                                                                                                <td>
                                                                                                    Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Other_Names</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)
                                                                                                        </span>
                                                                                                </td>
                                                                                                <td>
                                                                                                    Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Last_Name</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes
                                                                                                        </span>
                                                                                                </td>
                                                                                                <td>
                                                                                                    Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Phone</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 20</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Email</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Ghana_Post</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Country</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Address</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Value: Ghana. Maximum characters: 255</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>ID_Type</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>ID_Number</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Region_Code</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 5</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Estate_Code</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 5</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Estate_StreetName</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Estate_StreetNumber</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Estate_GhPost</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Estate_Address</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Plot_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Block_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Estate_House_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>File_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">
                                                                                                        No(Optional)</span>
                                                                                                </td>
                                                                                                <td>Maximum characters: 255
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>File_Type</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">
                                                                                                    Yes</span>
                                                                                                </td>
                                                                                                <td>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Bussiness_CertNo</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No
                                                                                                        (Optional)</span>
                                                                                                </td>
                                                                                                <td>Required if File_Type value is Personal</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Interest_Type</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Property_Use</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Plot_Size</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Yes</span>
                                                                                                </td>
                                                                                                <td></td> 
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Property_Class</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">Yes</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Contract_Type</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">Yes</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Commencement_Date</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Final_PaymentDate</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Keys_Collect_Date</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Purchase_Date</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Purchase_Price</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Required</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Lease_Period</td>
                                                                                                <td><span
                                                                                                        class="badge bg-danger">Required</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Unit_Type</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Unit_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Room_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Compound_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Apartment_No</td>
                                                                                                <td><span
                                                                                                        class="badge bg-success">No(Optional)</span>
                                                                                                </td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </li>
                                                                                <li
                                                                                    class="number-circle-list--list-item">
                                                                                    Do not add, edit or delete any
                                                                                    column name/header.</li>
                                                                                <li
                                                                                    class="number-circle-list--list-item">
                                                                                    The file size should not be larger
                                                                                    than 10 MB.</li>
                                                                                <li
                                                                                    class="number-circle-list--list-item">
                                                                                    Accepted file types: <b
                                                                                        class="text-primary">CSV</b>.
                                                                                </li>
                                                                            </ol>
                                                                        </div>
                                                                    </details>
                                                                    <div class="form-group mt-8">
                                                                        <label for="fileUpload">Upload File
                                                                            <span
                                                                                class="required text-danger">*</span></label>
                                                                        <div class="input-group">
                                                                            <input @change="onFileChange"
                                                                                class="form-control" type="file"
                                                                                x-ref="fileInput" accept=".csv"
                                                                                required />
                                                                            <div class="input-group-text">
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-danger"
                                                                                    style="font-size: 0.6rem;"
                                                                                    title="Remove file"
                                                                                    @click="removeUploadedFile">
                                                                                    <i class="fas fa-times"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                        <p class="text-danger mt-1" x-text="errMsg"></p>
                                                                        <p class="text-success mt-1" x-text="successMsg"></p>
                                                                        <ul>
                                                                        <template
                                                                        x-for="err,i in errors"
                                                                        :key="i">
                                                                          <li class=" font-semibold text-sm" x-text="err"></li>
                                                                             </template>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <!-- /.box-body -->
                                                            <div class="box-footer pull-right">
                                                                <a type="button" class="btn btn-danger-light me-1"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    Close
                                                                </a>

                                                                <button type="submit" :disable="uploading"
                                                                    :class="{ 'opacity50': uploading }"
                                                                    class="btn btn-primary">Import </button>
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
        <?php include '../../layouts/admin/footer.php'; ?>

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->



    <!-- Specific javascript files for this page will be here -->
    <script src="../../resources/js/components/estates.js"></script>
    <script src="./../../resources/js/choices.min.js"></script>
    <?php include '../../layouts/admin/scripts-new.php'; ?>


    <script>
        $(document).ready(function() {
            $('#estaccs').DataTable({
                "ordering": false
            });
        });
    </script>
</body>

</html>
