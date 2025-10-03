 <?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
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
                                    </span>
                                </h4>
                                <a class="btn btn-primary btn-md btn-bold col-2 float-end"
                                    href="../estates/edit-estate.php?id=<?= $estateOwnerInfo['account_no'] ?>">
                                    Edit Estate
                                </a>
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
                                                        class="ion-home"></i></span> <span
                                                    class="hidden-xs-down">Owner</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#estate"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-person"></i></span> <span
                                                    class="hidden-xs-down">Estate</span></a> </li>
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
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                                        <h4 class="box-title mt-40">Owner Info</h4>
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="390">Owner Name</td>
                                                                        <td> <?= $estateOwnerInfo['first_name'] . ' ' . $estateOwnerInfo['other_names'] . ' ' . $estateOwnerInfo['last_name'] ?>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Phone</td>
                                                                        <td> <?= $estateOwnerInfo['phone'] ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>E-mail</td>
                                                                        <td> <?= $estateOwnerInfo['email'] ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Ghana Post</td>
                                                                        <td> <?= $estateOwnerInfo['ghana_post'] ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Country</td>
                                                                        <td> <?= $estateOwnerInfo['country'] ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Residential Address</td>
                                                                        <td> <?= $estateOwnerInfo['address'] ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>ID Type</td>
                                                                        <td> <?= $estateOwnerInfo['id_type'] ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>ID Number</td>
                                                                        <td> <?= $estateOwnerInfo['id_number'] ?> </td>
                                                                    </tr>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="estate" role="tabpanel">
                                            <div class="p-15">
                                                <div class="row">
                                                   

                                                    <div class="box">

                                                        <!-- /.box-header -->
                                                        <div class="box-body">
                                                            <!-- Nav tabs -->
                                                            <ul class="nav nav-pills mb-20">
                                                                <li class=" nav-item"> <a href="#navpills2-1"
                                                                        class="nav-link active" data-bs-toggle="tab"
                                                                        aria-expanded="false">Estate Info</a> </li>
                                                                <li class="nav-item"> <a href="#navpills2-2"
                                                                        class="nav-link" data-bs-toggle="tab"
                                                                        aria-expanded="false">Location Info</a> </li>
                                                                <li class="nav-item"> <a href="#navpills2-3"
                                                                        class="nav-link" data-bs-toggle="tab"
                                                                        aria-expanded="false">Property Info</a> </li>
                                                            </ul>
                                                            <!-- Tab panes -->
                                                            <div class="tab-content">
                                                                <div id="navpills2-1" class="tab-pane active">
                                                                    <div class="row">
                                                                    <div class="col-md-4 col-sm-6">
                                                        <div class="box box-body b-1 text-center no-shadow">
                                                            <?php if(is_null($selectedPhoto)): ?>
                                                            <img src="../../resources/images/product/product-6.png"
                                                                id="est-image" class="img-fluid" alt="image" />
                                                            <?php else: ?>
                                                            <img src="<?= '../../media/' . PROPERTY_IMAGES . '/' . $selectedPhoto['file_name'] ?>"
                                                                id="est-image" class="img-fluid" alt="image" />
                                                            <?php endif ?>
                                                        </div>
                                                        <div class="clear"></div>
                                                    </div>
                                                    <div class="col-md-8 col-sm-6">
                                                           <h2 class="box-title mt-0 d-block">
                                                              <?= $estateOwnerInfo['account_no'] ?>
                                                            </h2>
                                                            <h2 class="box-title mt-0">
                                                                (<?= $estateOwnerInfo['estate_name'] ?>)</h2>
                                                            <div class="list-inline">
                                                                <span
                                                                    class="badge-xl badge <?= $estateOwnerInfo['account_status'] === 'Active' ? 'badge-success' : 'badge-danger' ?>"><?= $estateOwnerInfo['account_status'] ?></span>
                                                            </div>
                                                            <h1 class="pro-price mb-0 mt-20">GHS
                                                                <?= roundOff($estateOwnerInfo['purchase_price']) ?>
                                                                <!-- <span class="old-price">&#36;540</span>
                                                                <span class="text-danger">50% off</span> -->
                                                            </h1>
                                                            <hr>
                                                            <!-- <p>Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. but the majority have suffered alteration in some form, by injected humour</p> -->
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <div class="row">
                                                                        <div class="col-md-3 col-12">
                                                                            <h6>Plot Size</h6>
                                                                            <div class="input-group text-center">
                                                                                <span><?= $estateOwnerInfo['plot_size'] ?></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3 col-12">
                                                                            <h6>Number of years</h6>
                                                                            <div class="input-group text-center">
                                                                                <span><?= $estateOwnerInfo['number_of_years'] ?></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3 col-12">
                                                                            <h6>Lease Period (Years)</h6>
                                                                            <div class="input-group text-center">
                                                                                <span><?= $estateOwnerInfo['lease_period'] ?></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3 col-12">
                                                                            <h6>Lease Expiry Date</h6>
                                                                            <div class="input-group text-center">
                                                                                <span><?= (new Date($estateOwnerInfo['lease_expiry_date']))->format('d-F-Y') ?></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <hr>

                                                                                                                <!-- <h4 class="box-title mt-20">Key Highlights</h4>
                                                            <ul class="list-icons list-unstyled">
                                                            <li><i class="fa fa-check text-danger me-3"></i> Party Wear</li>
                                                            <li><i class="fa fa-check text-danger me-3"></i> Nam libero tempore, cum soluta nobis est</li>
                                                            <li><i class="fa fa-check text-danger me-3"></i> Omnis voluptas as placeat facere possimus omnis voluptas.</li>
                                                            </ul> -->
                                                    </div>
                                                                    </div>
                                                                </div>
                                                                <div id="navpills2-2" class="tab-pane">
                                                                    <div class="row">
                                                                        <div class="col-md-10">
                                                                            <div class="table-responsive">
                                                                                <table class="table">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td width="390">Estate
                                                                                                Name/Location</td>
                                                                                            <td> <?= $estateOwnerInfo['estate_name'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Street Name</td>
                                                                                            <td> <?= $estateOwnerInfo['street_name'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Street Number</td>
                                                                                            <td> <?= $estateOwnerInfo['street_number'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Region</td>
                                                                                            <td> <?= $estateOwnerInfo['region'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>House Number</td>
                                                                                            <td> <?= $estateOwnerInfo['house_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Ghana Post</td>
                                                                                            <td> <?= $estateOwnerInfo['estate_gh_post'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Property Address</td>
                                                                                            <td> <?= $estateOwnerInfo['estate_address'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Plot Number</td>
                                                                                            <td> <?= $estateOwnerInfo['plot_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Block Number</td>
                                                                                            <td> <?= $estateOwnerInfo['block_no'] ?>
                                                                                            </td>
                                                                                        </tr>

                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="navpills2-3" class="tab-pane">
                                                                    <div class="row">
                                                                        <div class="col-md-10">
                                                                            <div class="table-responsive">
                                                                                <table class="table">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td width="390">Estate
                                                                                                Account Number</td>
                                                                                            <td> <?= $estateOwnerInfo['account_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Rate</td>
                                                                                            <td> GHS
                                                                                                <?= $estateOwnerInfo['property_class_rate'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Account Status</td>
                                                                                            <td> <?= $estateOwnerInfo['account_status'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Interest Type</td>
                                                                                            <td> <?= $estateOwnerInfo['property_type'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Property Class</td>
                                                                                            <td> <?= $estateOwnerInfo['property_class'] ?>
                                                                                                -
                                                                                                GHS
                                                                                                <?= $estateOwnerInfo['property_class_rate'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Property Use</td>
                                                                                            <td><?= $estateOwnerInfo['property_use'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Contract Type</td>
                                                                                            <td> <?= $estateOwnerInfo['contract'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Number of years</td>
                                                                                            <td> <?= $estateOwnerInfo['number_of_years'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Lease Period (Years)
                                                                                            </td>
                                                                                            <td> <?= $estateOwnerInfo['lease_period'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Date of Purchase</td>
                                                                                            <td> <?= (new Date($estateOwnerInfo['purchase_date']))->format('d-F-Y') ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Purchase Price (GHS)
                                                                                            </td>
                                                                                            <td><?= roundOff($estateOwnerInfo['purchase_price']) ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Date of Commencement
                                                                                            </td>
                                                                                            <td><?= is_null($estateOwnerInfo['commencement_date']) ? '' : (new Date($estateOwnerInfo['commencement_date']))->format('d-F-Y') ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Date of Final Payment
                                                                                            </td>
                                                                                            <td><?= is_null($estateOwnerInfo['final_payment_date']) ? '' : (new Date($estateOwnerInfo['final_payment_date']))->format('d-F-Y') ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Date of Collection of
                                                                                                Keys </td>
                                                                                            <td><?= is_null($estateOwnerInfo['keys_collect_date']) ? '' : (new Date($estateOwnerInfo['keys_collect_date']))->format('d-F-Y') ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Date of Lease Expiry
                                                                                            </td>
                                                                                            <td><?= is_null($estateOwnerInfo['lease_expiry_date']) ? '' : (new Date($estateOwnerInfo['lease_expiry_date']))->format('d-F-Y') ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Date of Lease Renewal
                                                                                            </td>
                                                                                            <td><?= is_null($estateOwnerInfo['lease_renewal_date']) ? '' : (new Date($estateOwnerInfo['lease_renewal_date']))->format('d-F-Y') ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>File Number</td>
                                                                                            <td> <?= $estateOwnerInfo['file_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>File Type</td>
                                                                                            <td> <?= $estateOwnerInfo['file_type'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Business Cert Number
                                                                                            </td>
                                                                                            <td> <?= $estateOwnerInfo['buss_cert_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>Unit Type/Property
                                                                                                Category</td>
                                                                                            <td> <?= $estateOwnerInfo['unit_type'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <?php if($estateOwnerInfo['unit_type'] === 'Apartment'): ?>
                                                                                        <tr>
                                                                                            <td> Apartment Number</td>
                                                                                            <td> <?= $estateOwnerInfo['apart_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <?php elseif($estateOwnerInfo['unit_type'] === 'Compound'): ?>
                                                                                        <tr>
                                                                                            <td> Compound Number</td>
                                                                                            <td> <?= $estateOwnerInfo['compound_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td> Room Number</td>
                                                                                            <td> <?= $estateOwnerInfo['room_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <?php elseif($estateOwnerInfo['unit_type'] === 'Flat'): ?>
                                                                                        <tr>
                                                                                            <td> Flat Number</td>
                                                                                            <td> <?= $estateOwnerInfo['flat_no'] ?>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <?php endif ?>

                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- /.box-body -->
                                                    </div>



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
                                                                accept="img/png,img/jpeg,img/jpg" id="property_upload"
                                                                required>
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
                                                        <div id="gallery-content">

                                                            <div id="gallery-content-center" class="zoom-gallery">
                                                                <?php if(!empty($photos)): ?>
                                                                <?php foreach ($photos as $photo): ?>
                                                                <a href="<?= '../../media/' . PROPERTY_IMAGES . '/' . $photo['file_name'] ?>"
                                                                    data-gallery="multiimages"
                                                                    title="<?= $photo['file_name'] ?>"><img
                                                                        src="<?= '../../media/' . PROPERTY_IMAGES . '/' . $photo['file_name'] ?>"
                                                                        alt="gallery"
                                                                        class="all landscape isotope-item"
                                                                        style="position: absolute; left: 0px; top: 0px; transform: translate3d(305px, 0px, 0px) scale3d(1, 1, 1); opacity: 1;" />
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
                                            <div class="p-15 mt-12">
                                                <form
                                                    action="../../includes/sys-admin/estate/uploadEstateDocument.php?id=<?= $estateOwnerInfo['est_id'] ?>&acc=<?= $estateOwnerInfo['account_no'] ?>"
                                                    method="post" enctype="multipart/form-data">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div>
                                                            <label for="document_file_path" class="form-label"> Upload
                                                                Document </label>
                                                            <input class="form-control" type="file"
                                                                style="display: none;" name="document_file_path"
                                                                accept=".pdf,.docx,.doc" id="document-upload"
                                                                required>
                                                            <?= error('document_file_path') ?>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <label for="document-upload"
                                                                class="btn btn-primary btn-sm me-3"><i
                                                                    class="ti-plus"></i></label>
                                                            <button type="submit" class="float-end btn btn-primary">
                                                                Upload
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="p-15">
                                                <div>
                                                    <div class="box-header with-border mt-5">
                                                        <h4 class="box-title">Files</h4>
                                                    </div>
                                                    <div class="box-body">
                                                        <div class="media-list media-list-divided">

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
                                                                    <p class="fw-500 fs-16"
                                                                        style="margin-bottom: 5px;">
                                                                        <?= $doc['file_name'] ?></p>
                                                                    <span
                                                                        class="fw-500 fs-8"><?= humanFileSize($doc['size']) ?></span>
                                                                </div>
                                                                <div class="d-flex align-items-center"
                                                                    style="gap: 15px;">
                                                                    <a title="View" class="fs-18 text-gray"
                                                                        href="./view-file.php?id=<?= $doc['id'] ?>"><i
                                                                            class="fa fa-pencil"></i></a>
                                                                    <!-- <a title="Delete" class="fs-18 text-danger hover-danger"
                                                                                href="#"><i class="fa fa-trash"></i></a> -->
                                                                    <a title="Delete"
                                                                        onclick="delDoc('<?= $doc['id'] ?>')"
                                                                        id="del<?= $doc['id'] ?>"
                                                                        data-file="<?= $doc['file_name'] ?>"
                                                                        data-acc="<?= $estateOwnerInfo['account_no'] ?>"
                                                                        data-id="<?= $doc['id'] ?>"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target=".deldoc"
                                                                        class="fs-18 text-danger hover-danger"
                                                                        href="#"><i class="fa fa-trash"></i></a>
                                                                </div>
                                                            </div>
                                                            <?php elseif(getFileExtension($doc['file_name']) === 'doc' || getFileExtension($doc['file_name']) === 'docx' ):?>
                                                            <div class="media media-single px-0">
                                                                <div
                                                                    class="ms-0 me-15 bg-primary-light h-50 w-50 l-h-50 rounded text-center">
                                                                    <span class="fs-24 text-danger">
                                                                        <i class="fa fa-file-doc-o"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="title">
                                                                    <p class="fw-500 fs-16"
                                                                        style="margin-bottom: 5px;">
                                                                        <?= $doc['file_name'] ?></p>
                                                                    <span
                                                                        class="fw-500 fs-8"><?= humanFileSize($doc['size']) ?></span>
                                                                </div>
                                                                <div class="d-flex align-items-center"
                                                                    style="gap: 15px;">
                                                                    <a title="View" class="fs-18 text-gray"
                                                                        href="./view-file.php?id=<?= $doc['id'] ?>"><i
                                                                            class="fa fa-pencil"></i></a>
                                                                    <a title="Delete"
                                                                        class="fs-18 text-danger hover-danger"
                                                                        href="#"><i class="fa fa-trash"></i></a>
                                                                </div>
                                                            </div>
                                                            <?php else: ?>
                                                            <div class="media media-single px-0">
                                                                <div
                                                                    class="ms-0 me-15 bg-warning-light h-50 w-50 l-h-50 rounded text-center">
                                                                    <span class="fs-24 text-warning">
                                                                        <i class="fa fa-file-excel-o"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="title">
                                                                    <p class="fw-500 fs-16"
                                                                        style="margin-bottom: 5px;">
                                                                        <?= $doc['file_name'] ?></p>
                                                                    <span
                                                                        class="fw-500 fs-8"><?= humanFileSize($doc['size']) ?></span>
                                                                </div>
                                                                <div class="d-flex align-items-center"
                                                                    style="gap: 15px;">
                                                                    <a title="View"
                                                                        class="fs-18 text-gray hover-info"
                                                                        href="./view-file.php?id=<?= $doc['id'] ?>"><i
                                                                            class="fa fa-pencil"></i></a>
                                                                    <button title="Delete" role=""
                                                                        class="fs-18  hover-danger"
                                                                        onclick="delDoc('<?= $doc['id'] ?>')"
                                                                        id="del<?= $doc['id'] ?>"
                                                                        data-file="<?= $doc['file_name'] ?>"
                                                                        data-id="<?= $doc['id'] ?>"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target=".deldoc"><i
                                                                            class="fa fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <?php endif ?>
                                                            <?php endforeach ?>
                                                            <?php else: ?>
                                                            No files
                                                            <?php endif ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="tab-pane" id="estbills" role="tabpanel">
                                            <div class="p-15">
                                                <?php include '../../layouts/components/bills-table-new.php'; ?>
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

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <!-- Vendor JS -->
    <script src="../../resources/assets/icons/feather-icons/feather.min.js"></script>
    <script src="../../resources/assets/vendor_components/gallery/js/animated-masonry-gallery.js"></script>
    <script src="../../resources/assets/vendor_components/gallery/js/jquery.isotope.min.js"></script>
    <script src="../../resources/assets/vendor_components/Magnific-Popup-master/dist/jquery.magnific-popup.min.js"></script>
    <script src="../../resources/assets/vendor_components/Magnific-Popup-master/dist/jquery.magnific-popup-init.js">
    </script>


    <script src="../../resources/assets/js/template.js"></script>
    <script src="../../resources/assets/js/pages/gallery.js"></script>

    <script>
        let locInfoButton = document.querySelector('#locbtn');
        let propInfoButton = document.querySelector('#propbtn');

        locInfoButton.addEventListener('click', function(e) {

            e.preventDefault()

            document.querySelector('#loc').scrollIntoView({
                behavior: "smooth"
            })
        })

        propInfoButton.addEventListener('click', function(e) {
            e.preventDefault()

            document.querySelector('#prop').scrollIntoView({
                behavior: "smooth"
            })
        })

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
