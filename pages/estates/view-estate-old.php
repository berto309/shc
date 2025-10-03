<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/class/Date.php'; // includes date
require_once '../../includes/sys-admin/estate/showEstate.php'; // show estate details
$title = 'View Estate - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="javascript:void(0)">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="../estates/estates.php">Estates</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link"><?= $estateOwnerInfo['account_no'] ?></div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">

                            <div class="d-flex align-items-center justify-content-between"
                                style="padding:1.5rem; border-radius:10px; position:relative; margin-bottom:1.5rem; width:100%; box-shadow: 0 0 30px 0 rgba(82, 63, 105, 0.05); background-color:white;">
                                <h4>
                                    <span class="text-uppercase">
                                        <b><?= $estateOwnerInfo['account_no'] ?></b>
                                    </span> -
                                    <span class="badge 
                                        <?php if ($estateOwnerInfo['account_status'] === 'Active') {
                                            // code...
                                            echo 'badge-success';
                                        } elseif ($estateOwnerInfo['account_status'] === 'Inactive') {
                                            // code...
                                            echo 'badge-primary';
                                        } elseif ($estateOwnerInfo['account_status'] === 'Pending') {
                                            // code...
                                            echo 'badge-danger';
                                        } else {
                                            echo 'badge-dark';
                                        }
                                        ?>">
                                        <?= $estateOwnerInfo['account_status'] ?>
                                    </span>
                                </h4>
                                <?php if(can(EDIT_ESTATE_PROPERTY)): ?>
                                <a class="btn btn-primary btn-md btn-bold col-md-2 pull-right"
                                    href="../estates/edit-estate.php?id=<?= $estateOwnerInfo['account_no'] ?>">
                                    Edit Estate
                                </a>
                                <?php endif ?>
                            </div>
                        </div>

                        <div class="col-xl-12 col-12">
                            <div class="d-flex align-items-center justify-content-between"
                                style="padding:1.5rem; border-radius:10px; position:relative; margin-bottom:1.5rem; width:100%; box-shadow: 0 0 30px 0 rgba(82, 63, 105, 0.05); background-color:white;">
                                <h4>
                                    <?php if ($accountBal > 0):?>
                                    <span class="btn btn-md" style="border-color: red;">
                                        <b>Account Bal: GHS <?= roundOff($accountBal) ?></b>
                                    </span>
                                    <?php else:?>
                                    <span class="btn btn-md" style="border-color: green;">
                                        <b>Account Bal: GHS
                                            <?php
                                            $wallet_value = $accountBal * -1;
                                            roundOff($wallet_value);
                                            ?>
                                        </b>
                                    </span>
                                    <?php endif;?>
                                </h4>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-tabs customtab2 text-uppercase" role="tablist">
                                        <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab"
                                                href="#owner" role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-home"></i></span> <span class="hidden-xs-down">Owner
                                                    Info</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#estateloc"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-person"></i></span> <span
                                                    class="hidden-xs-down">Location Info</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#property"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-person"></i></span> <span
                                                    class="hidden-xs-down">Property Info</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#images"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-email"></i></span> <span
                                                    class="hidden-xs-down">Images</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#docs"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-email"></i></span> <span
                                                    class="hidden-xs-down">Documents</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#estbills"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-email"></i></span> <span
                                                    class="hidden-xs-down">Bills</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#services"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-email"></i></span> <span
                                                    class="hidden-xs-down">Services</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#map"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-email"></i></span> <span
                                                    class="hidden-xs-down">Map</span></a> </li>
                                    </ul>
                                    <!-- Tab panes -->
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="owner" role="tabpanel">
                                            <div class="p-15">
                                                <div class="row mt-3">
                                                    <div class="col-md-12 mb-4 mt-0">
                                                        <?php if ($accountBal > 0):?>
                                                        <span class="btn btn-md pull-right"
                                                            style="border-color: red;">
                                                            <b>Account Bal: GHS <?= roundOff($accountBal) ?></b>
                                                        </span>
                                                        <?php else:?>
                                                        <span class="btn btn-md pull-right"
                                                            style="border-color: green;">
                                                            <b>Account Bal: GHS
                                                                <?php
                                                                $wallet_value = $accountBal * -1;
                                                                roundOff($wallet_value);
                                                                ?>
                                                            </b>
                                                        </span>
                                                        <?php endif;?>
                                                    </div>

                                                    <dl class="col-md-4">
                                                        <dt>Owner</dt>
                                                        <dd><?= $estateOwnerInfo['owner_title'] . ' ' . $estateOwnerInfo['first_name'] . ' ' . $estateOwnerInfo['other_names'] . ' ' . $estateOwnerInfo['last_name'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Phone</dt>
                                                        <dd><?= $estateOwnerInfo['phone'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Email</dt>
                                                        <dd><?= $estateOwnerInfo['email'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Ghana Post</dt>
                                                        <dd><?= $estateOwnerInfo['ghana_post'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Country</dt>
                                                        <dd><?= $estateOwnerInfo['country'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Residential Address</dt>
                                                        <dd><?= $estateOwnerInfo['address'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>ID Type</dt>
                                                        <dd><?= $estateOwnerInfo['id_type'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>ID Number</dt>
                                                        <dd><?= $estateOwnerInfo['id_number'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Wallet</dt>
                                                        <dd>GHS <?php roundOff($estateOwnerInfo['owner_wallet']); ?></dd>
                                                    </dl>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="estateloc" role="tabpanel">
                                            <div class="p-15">
                                                <div class="row mt-40">

                                                    <dl class="col-md-4">
                                                        <dt>Estate</dt>
                                                        <dd><?= $estateOwnerInfo['estate_name'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Street Name</dt>
                                                        <dd><?= $estateOwnerInfo['street_name'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Street Number</dt>
                                                        <dd><?= $estateOwnerInfo['street_number'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Region</dt>
                                                        <dd><?= $estateOwnerInfo['region'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>House Number</dt>
                                                        <dd><?= $estateOwnerInfo['house_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Ghana Post</dt>
                                                        <dd><?= $estateOwnerInfo['estate_gh_post'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Property Address</dt>
                                                        <dd><?= $estateOwnerInfo['estate_address'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Plot Number</dt>
                                                        <dd><?= $estateOwnerInfo['plot_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Block Number</dt>
                                                        <dd><?= $estateOwnerInfo['block_no'] ?>
                                                        </dd>
                                                    </dl>


                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="property" role="tabpanel">
                                            <div class="p-15">
                                                <div class="row mt-40">

                                                    <dl class="col-md-4">
                                                        <dt>Estate Account Number</dt>
                                                        <dd><?= $estateOwnerInfo['account_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Rate</dt>
                                                        <dd>GHS <?= $estateOwnerInfo['property_class_rate'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Account Status</dt>
                                                        <dd> <?= $estateOwnerInfo['account_status'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Interest Type</dt>
                                                        <dd><?= $estateOwnerInfo['property_type'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Plot Size</dt>
                                                        <dd><?= $estateOwnerInfo['plot_size'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Property Class</dt>
                                                        <dd><?= $estateOwnerInfo['property_class'] ?> - GHS
                                                            <?= $estateOwnerInfo['property_class_rate'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Property Use</dt>
                                                        <dd><?= $estateOwnerInfo['property_use'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Contract Type</dt>
                                                        <dd><?= $estateOwnerInfo['contract'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Number of years</dt>
                                                        <dd><?= $estateOwnerInfo['number_of_years'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Lease Period (Years)</dt>
                                                        <dd><?= $estateOwnerInfo['lease_period'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Date of Purchase</dt>
                                                        <dd> <?= !is_null($estateOwnerInfo['purchase_date']) ? (new Date($estateOwnerInfo['purchase_date']))->format('d-F-Y') : '' ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Purchase Price (GHS)</dt>
                                                        <dd><?= roundOff($estateOwnerInfo['purchase_price']) ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Date of Commencement</dt>
                                                        <dd><?= is_null($estateOwnerInfo['commencement_date']) ? '' : (new Date($estateOwnerInfo['commencement_date']))->format('d-F-Y') ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Date of Final Payment</dt>
                                                        <dd><?= is_null($estateOwnerInfo['final_payment_date']) ? '' : (new Date($estateOwnerInfo['final_payment_date']))->format('d-F-Y') ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Date of Collection of Keys</dt>
                                                        <dd><?= is_null($estateOwnerInfo['keys_collect_date']) ? '' : (new Date($estateOwnerInfo['keys_collect_date']))->format('d-F-Y') ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Date of Lease Expiry</dt>
                                                        <dd><?= is_null($estateOwnerInfo['lease_expiry_date']) ? '' : (new Date($estateOwnerInfo['lease_expiry_date']))->format('d-F-Y') ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Date of Lease Renewal</dt>
                                                        <dd><?= is_null($estateOwnerInfo['lease_renewal_date']) ? '' : (new Date($estateOwnerInfo['lease_renewal_date']))->format('d-F-Y') ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>File Number</dt>
                                                        <dd><?= $estateOwnerInfo['file_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>File Type</dt>
                                                        <dd><?= $estateOwnerInfo['file_type'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Business Cert Number</dt>
                                                        <dd><?= $estateOwnerInfo['buss_cert_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt>Unit Type/Property Category</dt>
                                                        <dd> <?= $estateOwnerInfo['unit_type'] ?>
                                                        </dd>
                                                    </dl>
                                                    <?php if($estateOwnerInfo['unit_type'] === 'Apartment'): ?>
                                                    <dl class="col-md-4">
                                                        <dt> Apartment Number</dt>
                                                        <dd> <?= $estateOwnerInfo['apart_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <?php elseif($estateOwnerInfo['unit_type'] === 'Compound'): ?>
                                                    <dl class="col-md-4">
                                                        <dt> Compound Number</dt>
                                                        <dd> <?= $estateOwnerInfo['compound_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <dl class="col-md-4">
                                                        <dt> Room Number</dt>
                                                        <dd> <?= $estateOwnerInfo['room_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <?php elseif($estateOwnerInfo['unit_type'] === 'Flat'): ?>
                                                    <dl class="col-md-4">
                                                        <dt> Flat Number</dt>
                                                        <dd> <?= $estateOwnerInfo['flat_no'] ?>
                                                        </dd>
                                                    </dl>
                                                    <?php endif ?>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="images" role="tabpanel">
                                            <div class="col-12 p-15">
                                                <form
                                                    action="../../includes/sys-admin/estate/uploadEstateImage.php?id=<?= $estateOwnerInfo['est_id'] ?>&acc=<?= $estateOwnerInfo['account_no'] ?>"
                                                    method="post" enctype="multipart/form-data">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div>
                                                            <label for="property_img_path" class="form-label"> Upload
                                                                Picture of Property </label>
                                                            <input class="form-control" type="file"
                                                                name="property_img_path" style="display: none;"
                                                                accept=".png,.jpeg,.jpg" id="property_upload"
                                                                required>
                                                            <span class="text-muted mt-1">Accepted file types:
                                                                .PNG,.JPEG,.JPG</span>
                                                            <?= error('property_img_path') ?>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <label for="property_upload"
                                                                class="btn btn-primary btn-sm me-3"><i
                                                                    class="ti-plus"></i></label>
                                                            <button type="submit" class="float-end btn btn-primary">
                                                                Upload
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div id="gallery" class="p-15">
                                                <!-- Default box -->
                                                <div class="box bg-transparent no-shadow b-0">
                                                    <div class="box-body">
                                                        <div id="gallery-content" class="zoom-gallery gallery-content-center-full isotope" style="position: relative; overflow: hidden; height: 1263.95px;">

                                                            <div id="gallery-content-center" class="zoom-gallery">
                                                                <?php if(!empty($photos)): ?>
                                                                     <?php foreach ($photos as $photo): ?>
                                                                <a href="<?= '../../media/' . PROPERTY_IMAGES . '/' . $photo['file_name'] ?>"
                                                                    data-gallery="multiimages"
                                                                    title="<?= $photo['file_name'] ?>">
                                                                    <img src="<?= '../../media/' . PROPERTY_IMAGES . '/' . $photo['file_name'] ?>"
                                                                        alt="gallery"
                                                                        class="all landscape isotope-item"
                                                                        style="position: absolute; left: 0px; top: 0px; transform: translate3d(305px, 0px, 0px) scale3d(1, 1, 1); opacity: 1; height: 250px;" />
                                                                </a>
                                                                <?php endforeach ?>
                                                                <?php else: ?>
                                                                No images
                                                                <?php endif ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.box-body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="docs" role="tabpanel">
                                            <div class="p-15">
                                                <?php if(can(VIEW_ESTATE_DOCUMENTS)): ?>
                                                <div class="mt-12">
                                                    <form
                                                        action="../../includes/sys-admin/estate/uploadEstateDocument.php?id=<?= $estateOwnerInfo['est_id'] ?>&acc=<?= $estateOwnerInfo['account_no'] ?>"
                                                        method="post" enctype="multipart/form-data">
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div>
                                                                <label for="document_file_path" class="form-label">
                                                                    Upload
                                                                    Document </label>
                                                                <input class="form-control" type="file"
                                                                    style="display: none;" name="document_file_path"
                                                                    accept=".pdf" id="document-upload" required>
                                                                <span class="text-muted mt-1">Accepted file types:
                                                                    .PDF</span>
                                                                <?= error('document_file_path') ?>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <label for="document-upload"
                                                                    class="btn btn-primary btn-sm me-3"><i
                                                                        class="ti-plus"></i></label>
                                                                <button type="submit"
                                                                    class="float-end btn btn-primary">
                                                                    Upload
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="mt-12">
                                                    <div>
                                                        <div class="box-header with-border mt-5">
                                                            <h4 class="box-title">Files</h4>
                                                        </div>
                                                        <div class="box-body">
                                                            <div class="media-list media-list-divided">

                                                                <?php foreach($paymentRs as $getReceipt):?>
                                                                <div class="media media-single px-0">
                                                                    <div
                                                                        class="ms-0 me-15 bg-danger-light h-50 w-50 l-h-50 rounded text-center">
                                                                        <a target="_blank" class="fs-24 text-danger"
                                                                            href="../../pages/transactions/print-receipt.php?id=<?= $getReceipt['id'] ?>">
                                                                            <i class="fa fa-file-pdf-o"></i>
                                                                        </a>
                                                                    </div>
                                                                    <div class="title">
                                                                        <p class="fw-500 fs-16"
                                                                            style="margin-bottom: 5px;">
                                                                            <?= $getReceipt['payment_date'] ?> -
                                                                            <?= $getReceipt['transaction_id'] ?> -
                                                                            <?= $getReceipt['payment_mode'] ?> - Receipt
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-flex align-items-center"
                                                                        style="gap: 15px;">
                                                                        <a title="View" target="_blank"
                                                                            class="fs-18 text-gray"
                                                                            href="../../pages/transactions/print-receipt.php?id=<?= $getReceipt['id'] ?>">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <?php endforeach;?>

                                                                <?php foreach($invoices as $getbillpdf):?>
                                                                <div class="media media-single px-0">
                                                                    <div
                                                                        class="ms-0 me-15 bg-danger-light h-50 w-50 l-h-50 rounded text-center">
                                                                        <a target="_blank" class="fs-24 text-danger"
                                                                            href="../../pages/billings/print-bill-details.php?id=<?= $getbillpdf['inv_no'] ?>">
                                                                            <i class="fa fa-file-pdf-o"></i>
                                                                        </a>
                                                                    </div>
                                                                    <div class="title">
                                                                        <p class="fw-500 fs-16"
                                                                            style="margin-bottom: 5px;">
                                                                            <?= $getbillpdf['bill_generated_date'] ?>
                                                                            <?= $getbillpdf['inv_no'] ?> -
                                                                            <?= $getbillpdf['bill_type'] ?> - Bill
                                                                        </p>
                                                                    </div>
                                                                    <div class="d-flex align-items-center"
                                                                        style="gap: 15px;">
                                                                        <a title="View" target="_blank"
                                                                            class="fs-18 text-gray"
                                                                            href="../../pages/billings/print-bill-details.php?id=<?= $getbillpdf['inv_no'] ?>">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                        <!-- <a title="Delete"
                                                                        onclick="delDoc('<?= $getbillpdf['id'] ?>')"
                                                                        id="del<?= $getbillpdf['id'] ?>"
                                                                        data-file="<?= $getbillpdf['file_name'] ?>"
                                                                        data-acc="<?= $estateOwnerInfo['account_no'] ?>"
                                                                        data-id="<?= $getbillpdf['id'] ?>"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target=".deldoc"
                                                                        class="fs-18 text-danger hover-danger"
                                                                        href="#"><i class="fa fa-trash"></i>
                                                                    </a> -->
                                                                    </div>
                                                                </div>
                                                                <?php endforeach;?>

                                                                <?php if(!empty($docs)): ?>
                                                                <?php foreach($docs as $doc): ?>
                                                                <?php if(getFileExtension($doc['file_name']) === 'pdf'): ?>
                                                                <div class="media media-single px-0">
                                                                    <div
                                                                        class="ms-0 me-15 bg-danger-light h-50 w-50 l-h-50 rounded text-center">
                                                                        <span class="fs-24 text-danger">
                                                                            <i class="fa fa-file-pdf-o"></i>
                                                                        </span>
                                                                    </div>
                                                                    <div class="title">
                                                                        <p style="margin-bottom: 4px;"
                                                                            class="fw-500 fs-16">
                                                                            <?= $doc['file_name'] ?></p>
                                                                        <p class="fw-500 fs-16">
                                                                            <?= $doc['created_at'] ?></p>
                                                                        <!-- <span class="fw-500 fs-8">
                                                                        <?= humanFileSize($doc['size']) ?>
                                                                    </span> -->
                                                                    </div>
                                                                    <div class="d-flex align-items-center"
                                                                        style="gap: 15px;">
                                                                        <a title="View" class="fs-18 text-gray"
                                                                            href="./view-file.php?id=<?= $doc['id'] ?>"><i
                                                                                class="fa fa-eye"></i></a>
                                                                        <!-- <a title="Delete" class="fs-18 text-danger hover-danger"
                                                                                href="#"><i class="fa fa-trash"></i></a> -->
                                                                    </div>
                                                                </div>
                                                                <?php else: ?>
                                                                <div class="media media-single px-0">
                                                                </div>
                                                                <?php endif ?>
                                                                <?php endforeach ?>
                                                                <?php else: ?>
                                                                <?php endif ?>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php else: ?>
                                                <h5 class="text-danger">Sorry, you're not authorized to view documents.
                                                </h5>
                                                <?php endif?>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="estbills" role="tabpanel">
                                            <div class="p-15">
                                                <?php if(can(ALL_BILLS)): ?>

                                                <div class="d-md-flex align-items-center justify-content-between"
                                                    style="padding:1.5rem; border-radius:10px; position:relative; margin-bottom:1.5rem; width:100%; box-shadow: 0 0 30px 0 rgba(82, 63, 105, 0.05); background-color:white;">
                                                    <h4>
                                                        <span class="text-uppercase">
                                                            <b>List Of all bills generated</b>
                                                        </span>
                                                    </h4>


                                                    <div class="d-md-flex align-items-center justify-content-between">
                                                        <button data-bs-target=".visa_type_input1"
                                                            style="white-space: nowrap;" data-bs-toggle="modal"
                                                            class="btn btn-primary btn-md mb-md-0 mb-2 btn-bold me-2">
                                                            Generate Bulk Bill Summary
                                                        </button>
                                                        <button data-bs-target=".visa_type_input"
                                                            style="white-space: nowrap;" data-bs-toggle="modal"
                                                            class="btn btn-primary btn-md btn-bold">
                                                            Generate Bulk Bill
                                                        </button>
                                                    </div>


                                                </div>

                                                <div class="table-responsive">
                                                    <table id="bills" class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th style="white-space: nowrap">Bill Generated Date
                                                                </th>
                                                                <th style="white-space: nowrap">Bill No</th>
                                                                <th style="white-space: nowrap">Type of Bill</th>
                                                                <th style="white-space: nowrap">Billing Type</th>
                                                                <th style="white-space: nowrap">Bill Amount</th>
                                                                <th style="white-space: nowrap">Discount</th>
                                                                <th style="white-space: nowrap">Penalty</th>
                                                                <th style="white-space: nowrap">Paid Amount </th>
                                                                <th style="white-space: nowrap">Outstanding Amount</th>
                                                                <th style="white-space: nowrap">Account No</th>
                                                                <th style="white-space: nowrap">File No</th>
                                                                <th style="white-space: nowrap">Owner name/Lesee</th>
                                                                <th style="white-space: nowrap">Contact</th>
                                                                <th style="white-space: nowrap">Bill Year</th>
                                                                <th style="white-space: nowrap">Bill Type</th>
                                                                <th style="white-space: nowrap">Bill Due Date</th>
                                                                <th style="white-space: nowrap">Rate</th>
                                                                <th style="white-space: nowrap">Class</th>
                                                                <th style="white-space: nowrap">Plot Size (Acres)</th>
                                                                <th style="white-space: nowrap">No of Years</th>
                                                                <th style="white-space: nowrap">Rate Multiplier</th>
                                                                <th style="white-space: nowrap">Username</th>
                                                                <?php if(can(ALL_PAYMENT_DETAILS)): ?>
                                                                <th style="white-space: nowrap">Action</th>
                                                                <?php endif ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($invoices as $invoice):?>
                                                            <tr>
                                                                <td style="white-space: nowrap;">
                                                                    <?= (new Date($invoice['bill_generated_date']))->format('d-M-Y H:i:s') ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <a href="../../pages/billings/bill-details.php?id=<?= $invoice['inv_no'] ?>"
                                                                        class="text-primary underline">
                                                                        <?= $invoice['inv_no'] ?>
                                                                    </a>
                                                                </td>
                                                                <td
                                                                    style="white-space: nowrap; text-transform: uppercase">
                                                                    <?= is_null($invoice['consolidated_batchid']) ? 'SINGLE' : 'CONSOLIDATED' ?>
                                                                </td>
                                                                <td
                                                                    style="white-space: nowrap; text-transform: uppercase">
                                                                    <?= $invoice['billing_type'] ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= roundOff($invoice['bill_amount']) ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= roundOff($invoice['discount']) ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= roundOff($invoice['penalty']) ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= roundOff($invoice['paid_amount']) ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= roundOff($invoice['out_amt']) ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['account_no'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['file_no'] ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['client'] ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['client_contact'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['bill_year'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['bill_type'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['bill_due_date'] ?? null ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= roundOff($invoice['rate']) ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['class'] ?>
                                                                </td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['plot_size'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['no_of_years'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['rate_multiplier'] ?></td>
                                                                <td style="white-space: nowrap;">
                                                                    <?= $invoice['created_by'] ?></td>
                                                                <?php if(can(ALL_PAYMENT_DETAILS)): ?>
                                                                    <td style="white-space: nowrap">
                                                                    <a href="./../transactions/bill-payments.php?id=<?= $invoice['inv_no'] ?>"
                                                                        class="btn btn-primary-light btn-sm">
                                                                        View Payments
                                                                    </a>
                                                                    </td>
                                                                <?php endif ?>
                                                            </tr>
                                                            <?php endforeach;?>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="4" class="text-right">TOTAL
                                                                </th>
                                                                <th style="white-space: nowrap;">GHS
                                                                    <?= roundOff($totalBillAmount) ?></th>
                                                                <th style="white-space: nowrap;">GHS
                                                                    <?= roundOff($totalDiscountAmount) ?></th>
                                                                <th style="white-space: nowrap;">GHS
                                                                    <?= roundOff($totalPenaltyAmount) ?></th>
                                                                <th style="white-space: nowrap;">GHS
                                                                    <?= roundOff($totalPaidAmount) ?></th>
                                                                <th style="white-space: nowrap;">GHS
                                                                    <?= roundOff($totalOutstandingAmount) ?></th>
                                                                <th colspan="13"></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                                <?php else: ?>
                                                <h5 class="text-danger">Sorry, you're not authorized to view bills.
                                                </h5>
                                                <?php endif?>
                                            </div>


                                        </div>
                                        <div class="tab-pane" id="services" role="tabpanel">
                                            <div class="p-15">

                                            </div>
                                        </div>
                                        <div class="tab-pane" id="map" role="tabpanel">
                                            <div class="p-15">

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

    <div id="chat-box-body">
        <div id="chat-circle" class="waves-effect waves-circle btn btn-circle btn-lg btn-warning l-h-70">
            <div id="chat-overlay"></div>
            <span class="icon-Group-chat fs-30"><span class="path1"></span><span class="path2"></span></span>
        </div>

        <div class="chat-box">
            <div class="chat-box-header p-15 d-flex justify-content-between align-items-center">
                <div class="btn-group">
                    <button
                        class="waves-effect waves-circle btn btn-circle btn-primary-light h-40 w-40 rounded-circle l-h-45"
                        type="button" data-bs-toggle="dropdown">
                        <span class="icon-Add-user fs-22"><span class="path1"></span><span
                                class="path2"></span></span>
                    </button>
                    <div class="dropdown-menu min-w-200">
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Color me-15"></span>
                            New Group</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Clipboard me-15"><span class="path1"></span><span
                                    class="path2"></span><span class="path3"></span><span
                                    class="path4"></span></span>
                            Contacts</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Group me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Groups</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Active-call me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Calls</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Settings1 me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Question-circle me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
                            Help</a>
                        <a class="dropdown-item fs-16" href="#">
                            <span class="icon-Notifications me-15"><span class="path1"></span><span
                                    class="path2"></span></span>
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
                    <a id="chat-box-toggle"
                        class="waves-effect waves-circle btn btn-circle btn-danger-light h-40 w-40 rounded-circle l-h-45"
                        href="#">
                        <span class="icon-Close fs-22"><span class="path1"></span><span
                                class="path2"></span></span>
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
                    <input type="text" id="chat-input" placeholder="Send a message..." />
                    <button type="submit" class="chat-submit" id="chat-submit">
                        <span class="icon-Send fs-22"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade deldoc" id="del" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body">
                    <form class="form" method="post" id="deldocform" action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="fa fa-trash-o me-15"></i> <b>Delete <span id="file_name"></span></b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <p>This action can't be reverted.</p>
                            </div>
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer pull-right">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </a>
                            <input type="submit" class="btn btn-danger" value="Yes, Delete" />
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- bull bill summary -->
    <div class="modal fade visa_type_input1" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body" x-data="totalbillsum">
                    <form class="form" method="get" id="summaryform"
                        action="">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="ti-file me-15"></i> <b>Generate Bulk
                                    Bill Summary for
                                    <span><?= $id ?></span>
                                </b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="year_from_sum" class="form-label">Bill Year From <span
                                                class="text-danger">*</span> </label>
                                        <select @change="yearSelected"  class="form-select" name="year_from" id="year_from_sum" required>
                                            <option value="">Select</option>
                                            <?php generateBillYearRangeYears(); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="year_to_sum" class="form-label">Bill Year To</label>
                                        <select @change="yearSelected()"  class="form-select" name="year_to" id="year_to_sum">
                                            <option value="">Select</option>
                                            <?php generateBillYearRangeYears(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <!-- /.box-body -->
                        <div class="box-footer pull-right">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </a>

                           
                            <a type="button" id="billsum" href="" class="btn btn-primary">Get Bulk Bill </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk bill  -->
    <div class="modal fade visa_type_input" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel"></h4>
                    <a type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></a>
                </div>
                <div class="modal-body">
                    <form class="form" method="post"
                        action="../../includes/sys-admin/estate/goToEstateBulkBills.php">
                        <div class="box-body">
                            <h4 class="box-title text-dark text-uppercase mb-0">
                                <i class="ti-file me-15"></i> <b>Generate Bulk
                                    Bill for
                                    <span><?= $id ?></span>
                                </b>
                            </h4>
                            <hr class="my-15">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="year_from" class="form-label">Bill Year From <span
                                                class="text-danger">*</span> </label>
                                        <select class="form-select" name="year_from" id="year_from" required>
                                            <option value="">Select</option>
                                            <?php generateBillYearRangeYears(); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="year_to" class="form-label">Bill Year To</label>
                                        <select class="form-select" name="year_to" id="year_to">
                                            <option value="">Select</option>
                                            <?php generateBillYearRangeYears(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="client_id" id="client_id"
                            value="<?= $estateOwnerInfo['owner'] ?>" />
                        <input type="hidden" name="estate_id" id="estate_id"
                            value="<?= $estateOwnerInfo['est_id'] ?>" />
                        <input type="hidden" name="acc_no" id="acc_no" value="<?= $id ?>" />
                        <!-- /.box-body -->
                        <div class="box-footer pull-right">
                            <a type="button" class="btn btn-danger-light me-1" data-bs-dismiss="modal"
                                aria-label="Close">
                                Close
                            </a>

                            <button type="submit" class="btn btn-primary">Get Bulk Bill </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <!-- Vendor JS -->
    <script src="../../resources/assets/icons/feather-icons/feather.min.js"></script>
    <script src="../../resources/assets/vendor_components/gallery/js/animated-masonry-gallery.js"></script>
    <script src="../../resources/assets/vendor_components/gallery/js/jquery.isotope.min.js"></script>
    <script src="../../resources/assets/vendor_components/Magnific-Popup-master/dist/jquery.magnific-popup.min.js"></script>
    <script src="../../resources/assets/vendor_components/Magnific-Popup-master/dist/jquery.magnific-popup-init.js">
    </script>

    <script>
          document.addEventListener('alpine:init', () => {
            Alpine.data('totalbillsum', () => ({
               

                yearSelected() {

                    let acc = '<?= $id ?>'
                    let toYear = document.querySelector('#year_to_sum')
                    let fromYear = document.querySelector('#year_from_sum')

                    if(toYear.value.length > 0) {

                        document.querySelector('#billsum').setAttribute('href',
                        '../../pages/estates/total-bill-year-range-summary.php?id=' + acc + '&from=' + fromYear.value + '&to=' + toYear.value);
                    
                    } else {

                        document.querySelector('#billsum').setAttribute('href',
                        '../../pages/estates/total-bill-year-range-summary.php?id=' + acc + '&from=' + fromYear.value);

                    }
                }
            }))
        })
    </script>

    <script>
        $(document).ready(function() {
            $('#bills').DataTable({
                "ordering": false
            });

      
        });
    </script>

    <script src="../../resources/assets/js/template.js"></script>
    <script src="../../resources/assets/js/pages/gallery.js"></script>

    <script>
       
    

        function delDoc(id) {

            let element = '#del' + id
            let item = document.querySelector(element);
            document.querySelector('#file_name').innerHTML = item.dataset.file;
            document.querySelector('#deldocform').setAttribute('action',
                '../../includes/sys-admin/estate/deleteEstateDocument.php?id=' + item.dataset.id + '&acc=' + item
                .dataset.acc);
        }

    </script>

</body>

</html>
