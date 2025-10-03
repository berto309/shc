<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/setEstateFormData.php';
require_once '../../includes/sys-admin/estate/showEstate.php'; // show estate
$title = 'Edit Estate - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../estates/estates.php">Estates</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link"><?= $estateOwnerInfo['account_no'] ?></div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Edit Estate</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <h4 class="box-title">Owner/Estate Infomation</h4>
                                    <?php if(isset($_SESSION['errors'])) :?>
                                    <p class="text-primary mt-4">Please Check form for errors</p>
                                    <?php foreach($_SESSION['errors'] as $key => $error): ?>
                                    <?php foreach($error as $key => $err): ?>
                                    <ul class="mt-1">
                                        <li class="text-danger"><?= $err ?></li>
                                    </ul>
                                    <?php endforeach ?>
                                    <?php endforeach ?>
                                    <?php endif ?>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-tabs customtab2 text-uppercase" role="tablist">
                                        <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab"
                                                href="#bill" role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-home"></i></span> <span class="hidden-xs-down">Owner
                                                    Info</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#single"
                                                role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-person"></i></span> <span
                                                    class="hidden-xs-down">Location Info</span></a> </li>

                                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab"
                                                href="#payhistory" role="tab"><span class="hidden-sm-up"><i
                                                        class="ion-email"></i></span> <span
                                                    class="hidden-xs-down">Property Info</span></a> </li>
                                    </ul>
                                    <!-- Tab panes -->
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="bill" role="tabpanel">
                                            <div x-data="createpersonal" class="p-15">
                                                <form
                                                    action="./../../includes/sys-admin/estate/updateEstateOwnerInfo.php?id=<?= $owner['id'] ?>&estate=<?= $estateOwnerInfo['account_no'] ?>"
                                                    method="post" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }">
                                                    <div class="row">
                                                        <?php if(!in_array(old('owner_title', $owner['owner_title']), $ownerTitles)): ?>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="owner_title" class="form-label">Title <span
                                                                        class="text-danger">*</span></label>
                                                                <select @change="otherNameSelected"
                                                                    class="form-select required" id="owner_title"
                                                                    name="owner_title" required>
                                                                    <option value="">Select</option>
                                                                    <?php foreach($ownerTitles as $title): ?>
                                                                    <option value="<?= $title ?>"
                                                                        <?= $title === 'Others' ? 'selected' : '' ?>>
                                                                        <?= $title ?></option>
                                                                    <?php endforeach ?>
                                                                </select>
                                                                <?= error('owner_title') ?>
                                                            </div>
                                                        </div>
                                                        <?php else: ?>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="owner_title" class="form-label">Title<span
                                                                        class="text-danger">*</span></label>
                                                                <select @change="otherNameSelected"
                                                                    class="form-select required" id="owner_title"
                                                                    name="owner_title" required>
                                                                    <option value="">Select</option>
                                                                    <?php foreach($ownerTitles as $title): ?>
                                                                    <option value="<?= $title ?>"
                                                                        <?= old('owner_title', $owner['owner_title']) === $title ? 'selected' : '' ?>>
                                                                        <?= $title ?></option>
                                                                    <?php endforeach ?>
                                                                </select>
                                                                <?= error('owner_title') ?>
                                                            </div>
                                                        </div>
                                                        <?php endif ?>
                                                        <div x-show="showOtherTitle" class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="other_title" class="form-label"> Other
                                                                    Title<span class="text-danger">*</span> </label>
                                                                <input type="text"
                                                                    value="<?= old('other_title', $owner['owner_title']) ?>"
                                                                    autofocus autocomplete="off"
                                                                    placeholder="Enter title" class="form-control"
                                                                    id="other_title" name="other_title"
                                                                    :required="showOtherTitle" />
                                                                <?= error('owner_title') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="first_name" class="form-label"> First Name
                                                                    <span class="text-danger">*</span> </label>
                                                                <input type="text"
                                                                    value="<?= old('first_name', $owner['first_name']) ?>"
                                                                    autofocus autocomplete="off"
                                                                    placeholder="Enter first name" minlength="3"
                                                                    class="form-control" id="first_name"
                                                                    name="first_name" required>
                                                                <?= error('first_name') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="last_name" class="form-label"> Last Name
                                                                    <span class="text-danger">*</span> </label>
                                                                <input type="text"
                                                                    value="<?= old('last_name', $owner['last_name']) ?>"
                                                                    autocomplete="off" placeholder="Enter last name"
                                                                    minlength="3" class="form-control required"
                                                                    id="last_name" name="last_name" required />
                                                                <?= error('last_name') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="other_names" class="form-label"> Other
                                                                    Names
                                                                </label>
                                                                <input type="text"
                                                                    value="<?= old('other_names', $owner['other_names']) ?>"
                                                                    autocomplete="off" placeholder="Enter other names"
                                                                    minlength="3" class="form-control"
                                                                    id="other_names" name="other_names" />
                                                                <?= error('other_names') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="phone" class="form-label"> Phone <span
                                                                        class="text-danger">*</span> </label>
                                                                <input type="tel" x-ref="phoneInput"
                                                                    id="phone" @input="validatePhoneNumber"
                                                                    class="form-control" id="phone"
                                                                    name="phone" required />
                                                                <input type="hidden" name="phone"
                                                                    x-model="phoneNumber"
                                                                    value="<?= old('phone', $owner['phone']) ?>" />
                                                                <input type="hidden" name="country_code"
                                                                    x-model="countryCode"
                                                                    value="<?= old('country_code', $owner['country_code']) ?>" />
                                                                <p class='text-danger mt-1' x-text="errorMessage"></p>
                                                                <?= error('phone') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="email-address" class="form-label"> E-mail
                                                                    <span class="text-danger">*</span> </label>
                                                                <input type="email" id="email-address"
                                                                    value="<?= old('email', $owner['email']) ?>"
                                                                    autocomplete="off" placeholder="Enter email"
                                                                    class="form-control required email"
                                                                    id="email-address" name="email" required />
                                                                <?= error('email') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="notify_via" class="form-label"> Notify
                                                                    user
                                                                    via <span class="text-danger">*</span> </label>
                                                                <select class="form-select required" id="notify_via"
                                                                    name="notify_via" required>
                                                                    <option value="">Select</option>
                                                                    <option value="<?= EMAIL ?>"
                                                                        <?= $owner['notify_via'] === EMAIL ? 'selected' : '' ?>>
                                                                        <?= EMAIL ?></option>
                                                                    <option value="<?= SMS ?>"
                                                                        <?= $owner['notify_via'] === SMS ? 'selected' : '' ?>>
                                                                        <?= SMS ?></option>
                                                                    <option value="<?= BOTH ?>"
                                                                        <?= $owner['notify_via'] === BOTH ? 'selected' : '' ?>>
                                                                        <?= BOTH ?></option>
                                                                </select>
                                                                <?= error('notify_via') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="ghana_post" class="form-label"> Ghana Post
                                                                </label>
                                                                <input type="text" id="ghana_post"
                                                                    value="<?= old('ghana_post', $owner['ghana_post']) ?>"
                                                                    autocomplete="off" placeholder="Enter ghana post"
                                                                    class="form-control" name="ghana_post" />
                                                                <?= error('ghana_post') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="country-select" class="form-label">Select
                                                                    Nationality country <span
                                                                        class="text-danger">*</span>
                                                                </label>
                                                                <select id="country-select" class="required"
                                                                    value="<?= old('country') ?>" name="country"
                                                                    required>
                                                                    <option value="">Select</option>
                                                                </select>
                                                                <?= error('country') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="residential-address" class="form-label">
                                                                    Residential Address <span
                                                                        class="text-danger">*</span>
                                                                </label>
                                                                <input type="address" id="residential-address"
                                                                    name="address"
                                                                    value="<?= old('address', $owner['address']) ?>"
                                                                    autocomplete="off" placeholder="Enter address"
                                                                    class="form-control" required />
                                                                <?= error('address') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="id_type" class="form-label">ID Type
                                                                </label>
                                                                <select class="form-select" id="id_type"
                                                                    name="id_type">
                                                                    <option value="">Select</option>
                                                                    <option value="Ghana Card"
                                                                        <?= old('id_type', $owner['id_type']) === 'Ghana Card' ? 'selected' : '' ?>>
                                                                        Ghana Card</option>
                                                                    <option value="Passport"
                                                                        <?= old('id_type', $owner['id_type']) === 'Passport' ? 'selected' : '' ?>>
                                                                        Passport</option>
                                                                </select>
                                                                <?= error('id_type') ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="id_number" class="form-label"> ID Number
                                                                </label>
                                                                <input type="text"
                                                                    value="<?= old('id_number', $owner['id_number']) ?>"
                                                                    autocomplete="off" placeholder="Enter ID Number"
                                                                    class="form-control" id="id_number"
                                                                    name="id_number" />
                                                                <?= error('id_number') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="box-footer">
                                                        <div class="d-flex justify-content-end align-items-center">
                                                            <button type="submit" :disabled="disableButton"  class="btn btn-primary" :class="{ 'opacity50' : disableButton }">
                                                                Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="single" role="tabpanel">
                                            <div class="p-15">
                                                <div x-data="location" class="p-15">
                                                    <form
                                                        action="./../../includes/sys-admin/estate/updateEstatePropertyLocationInfo.php?owner=<?= $owner['id'] ?>&estate=<?= $estateOwnerInfo['account_no'] ?>"
                                                        enctype="multipart/form-data" method="post" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="region-select" class="form-label">
                                                                        Region <span class="text-danger">*</span>
                                                                    </label>
                                                                    <select class="form-select required"
                                                                        value="<?= old('region_id', $estateOwnerInfo['region_id']) ?>"
                                                                        id="region-select" name="region_id" required>
                                                                        <option value="">Select</option>
                                                                    </select>
                                                                    <?= error('region_id') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="estate-select" class="form-label">
                                                                        Estate Name <span class="text-danger">*</span>
                                                                    </label>
                                                                    <select class="form-select"
                                                                        value="<?= old('estate_code_id', $estateOwnerInfo['estate_code_id']) ?>"
                                                                        id="estate-select" name="estate_code_id"
                                                                        required>
                                                                        <option value="">Select</option>
                                                                    </select>
                                                                    <input type="hidden" name="estate_name"
                                                                        id="property" value="" />
                                                                    <?= error('estate_code_id') ?>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="street_name" class="form-label">
                                                                        Street Name </label>
                                                                    <input type="text"
                                                                        value="<?= old('street_name', $estateOwnerInfo['street_name']) ?>"
                                                                        id="street_name" autocomplete="off"
                                                                        placeholder="Enter Street name"
                                                                        class="form-control" name="street_name"
                                                                        required />
                                                                    <?= error('street_name') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="street_number" class="form-label">
                                                                        Street Number </label>
                                                                    <input type="text"
                                                                        value="<?= old('street_number', $estateOwnerInfo['street_number']) ?>"
                                                                        id="street_number" autocomplete="off"
                                                                        placeholder="Enter Street number"
                                                                        class="form-control" name="street_number"
                                                                        required />
                                                                    <?= error('street_number') ?>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="estate_gh_post" class="form-label">
                                                                        Ghana Post (GPS) </label>
                                                                    <input type="text"
                                                                        value="<?= old('estate_gh_post', $estateOwnerInfo['estate_gh_post']) ?>"
                                                                        id="estate_gh_post" autocomplete="off"
                                                                        placeholder="Enter Ghana post address"
                                                                        class="form-control" name="estate_gh_post" />
                                                                    <?= error('estate_gh_post') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="estate_address" class="form-label">
                                                                        Property Address <span
                                                                            class="text-danger">*</span> </label>
                                                                    <input type="text"
                                                                        value="<?= old('estate_address', $estateOwnerInfo['estate_address']) ?>"
                                                                        id="estate_address" autocomplete="off"
                                                                        placeholder="Enter Ghana post address"
                                                                        class="form-control" name="estate_address"
                                                                        required />
                                                                    <?= error('estate_address') ?>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="plot_no" class="form-label"> Plot
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="text"
                                                                        value="<?= old('plot_no', $estateOwnerInfo['plot_no']) ?>"
                                                                        id="plot_no" autocomplete="off"
                                                                        placeholder="Enter Street name"
                                                                        class="form-control" name="plot_no"
                                                                        required />
                                                                    <?= error('plot_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="block_no" class="form-label"> Block
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="text"
                                                                        value="<?= old('plot_no', $estateOwnerInfo['block_no']) ?>"
                                                                        id="block_no" autocomplete="off"
                                                                        placeholder="Enter Block number"
                                                                        class="form-control" name="block_no"
                                                                        required />
                                                                    <?= error('block_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="house_no" class="form-label"> House
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="text"
                                                                        value="<?= old('house_no', $estateOwnerInfo['house_no']) ?>"
                                                                        id="house_no" autocomplete="off"
                                                                        placeholder="Enter Street number"
                                                                        class="form-control" name="house_no"
                                                                        required />
                                                                    <?= error('house_no') ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="box-footer">
                                                            <div class="d-flex justify-content-end align-items-center">
                                                                <button type="submit" :disabled="disableButton"  class="btn btn-primary" :class="{ 'opacity50' : disableButton }">
                                                                    Save
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="payhistory" role="tabpanel">
                                            <div class="p-15">
                                                <div x-data="property" class="p-15">
                                                    <form
                                                        action="./../../includes/sys-admin/estate/updateEstatePropertyInfo.php?owner=<?= $owner['id'] ?>&estate=<?= $estateOwnerInfo['account_no'] ?>"
                                                        enctype="multipart/form-data" method="post" @submit.prevent="if(!disableButton) {disableButton = true; $el.submit(); }">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="file_no" class="form-label"> File
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="text"
                                                                        value="<?= old('file_no', $estateOwnerInfo['file_no']) ?>"
                                                                        id="file_no" autocomplete="off"
                                                                        placeholder="Enter File number"
                                                                        class="form-control" name="file_no"
                                                                        required />
                                                                    <?= error('file_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display: none;">
                                                                <div class="form-group">
                                                                    <label for="property_img_path" class="form-label">
                                                                        Pictures of Property </label>
                                                                    <div>
                                                                        <a href="../estates/view-estate.php?id=<?= $estateOwnerInfo['account_no'] ?>"
                                                                            class="btn btn-primary btn-md col-3"
                                                                            style="width:100%; white-space:nowrap">Click
                                                                            To
                                                                            View</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display: none;">
                                                                <div class="form-group">
                                                                    <label for="document_file_path"
                                                                        class="form-label"> Property
                                                                        Documents </label>
                                                                    <div>
                                                                        <a href="../estates/view-estate.php?id=<?= $estateOwnerInfo['account_no'] ?>"
                                                                            class="btn btn-primary btn-md col-3"
                                                                            style="width:100%; white-space:nowrap">Click
                                                                            To
                                                                            View</a>
                                                                    </div>
                                                                    <?= error('document_file_path') ?>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="file_type_id" class="form-label">File
                                                                        Type <span class="text-danger">*</span>
                                                                    </label>
                                                                    <select class="form-select" required
                                                                        @change="fileTypeSelected" id="file_type_id"
                                                                        name="file_type_id" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($fileTypes as $ftype): ?>
                                                                        <option value="<?= $ftype['id'] ?>"
                                                                            <?= $estateOwnerInfo['file_type_id'] == $ftype['id'] ? 'selected' : ' ' ?>>
                                                                            <?= $ftype['name'] ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('file_type_id') ?>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="account_status"
                                                                        class="form-label">Account Status
                                                                        <span class="text-danger">*</span> </label>
                                                                    <select class="form-select" required
                                                                        id="account_status" name="account_status"
                                                                        required>
                                                                        <option value="">Select</option>
                                                                        <option value="Pending"
                                                                            <?= old('account_status', $estateOwnerInfo['account_status']) === 'Pending' ? 'selected' : ' ' ?>>
                                                                            Pending</option>
                                                                        <option value="Active"
                                                                            <?= old('account_status', $estateOwnerInfo['account_status']) === 'Active' ? 'selected' : ' ' ?>>
                                                                            Active</option>
                                                                        <option value="Suspended"
                                                                            <?= old('account_status', $estateOwnerInfo['account_status']) === 'Inactive' ? 'selected' : ' ' ?>>
                                                                            Inactive</option>
                                                                        <option value="Expired"
                                                                            <?= old('account_status', $estateOwnerInfo['account_status']) === 'Expired' ? 'selected' : ' ' ?>>
                                                                            Expired</option>
                                                                    </select>
                                                                    <?= error('account_status') ?>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4" x-show="showBussCertInput">
                                                                <div class="form-group">
                                                                    <label for="buss_cert_no" class="form-label">
                                                                        Bussiness Cert
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="text"
                                                                        value="<?= old('buss_cert_no', $estateOwnerInfo['buss_cert_no']) ?>"
                                                                        id="buss_cert_no"
                                                                        placeholder="Enter bussiness cert number"
                                                                        autocomplete="off" class="form-control"
                                                                        :class="{ 'required': showBussCertInput }"
                                                                        name="buss_cert_no"
                                                                        :required="showBussCertInput" />
                                                                    <?= error('buss_cert_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="property_type_id"
                                                                        class="form-label">Interest Type
                                                                        <span class="text-danger">*</span> </label>
                                                                    <select class="form-select" id="property_type_id"
                                                                        name="property_type_id" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($propertyTypes as $ptype): ?>
                                                                        <option value="<?= $ptype['id'] ?>"
                                                                            <?= $estateOwnerInfo['property_type_id'] == $ptype['id'] ? 'selected' : ' ' ?>>
                                                                            <?= $ptype['name'] ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('property_type_id') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="property_use"
                                                                        class="form-label">Property Use
                                                                        <span class="text-danger">*</span> </label>
                                                                    <select class="form-select" id="property_use"
                                                                        name="property_use" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($propertyUses as $puse): ?>
                                                                        <option value="<?= $puse['name'] ?>"
                                                                            <?= $estateOwnerInfo['property_use'] === $puse['name'] ? 'selected' : ' ' ?>>
                                                                            <?= $puse['name'] ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('property_use') ?>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="plot_size" class="form-label"> Plot
                                                                        Size <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="number"
                                                                        value="<?= old('plot_size', $estateOwnerInfo['plot_size']) ?>"
                                                                        id="plot_size" autocomplete="off"
                                                                        pattern="^\d+(?:\.\d{1,2})?$"
                                                                        onblur=" this.parentNode.parentNode.style.backgroundColor=/^\d+(?:\.\d{1,2})?$/.test(this.value)?'inherit':'red'"
                                                                        class="form-control" name="plot_size"
                                                                        required />
                                                                    <?= error('plot_size') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="property_class_id"
                                                                        class="form-label">Property
                                                                        Class <span class="text-danger">*</span>
                                                                    </label>
                                                                    <select class="form-select" id="property_class_id"
                                                                        name="property_class_id" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($propertyClasses as $pclass): ?>
                                                                        <option value="<?= $pclass['id'] ?>"
                                                                            <?= old('property_class_id', $estateOwnerInfo['property_class_id']) == $pclass['id'] ? 'selected' : ' ' ?>>
                                                                            <?= $pclass['name'] ?> - GHS
                                                                            <?= $pclass['rate'] ?>
                                                                        </option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('property_class_id') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="contract_type_id"
                                                                        class="form-label">Contract Type
                                                                        <span class="text-danger">*</span> </label>
                                                                    <select class="form-select" id="contract_type_id"
                                                                        name="contract_type_id" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($contractTypes as $ctype): ?>
                                                                        <option
                                                                            value="<?= $estateOwnerInfo['contract_type_id'] ?>"
                                                                            <?= old('contract_type_id', $estateOwnerInfo['contract_type_id']) == $ctype['id'] ? 'selected' : ' ' ?>>
                                                                            <?= $ctype['name'] ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('contract_type_id') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="commencement_date"
                                                                        class="form-label">Date of
                                                                        Commencement <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="date"
                                                                        value="<?= old('commencement_date', $estateOwnerInfo['commencement_date']) ?>"
                                                                        id="commencement_date" autocomplete="off"
                                                                        class="form-control" name="commencement_date"
                                                                        required />
                                                                    <?= error('commencement_date') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="final_payment_date"
                                                                        class="form-label"> Date of
                                                                        Final Payment <span
                                                                            class="text-danger">*</span> </label>
                                                                    <input type="date"
                                                                        value="<?= old('final_payment_date', $estateOwnerInfo['final_payment_date']) ?>"
                                                                        id="final_payment_date" autocomplete="off"
                                                                        class="form-control" name="final_payment_date"
                                                                        required />
                                                                    <?= error('final_payment_date') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="keys_collect_date" class="form-label">
                                                                        Date of
                                                                        Collection of Keys <span
                                                                            class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="date"
                                                                        value="<?= old('keys_collect_date', $estateOwnerInfo['keys_collect_date']) ?>"
                                                                        id="keys_collect_date" autocomplete="off"
                                                                        class="form-control" name="keys_collect_date"
                                                                        required />
                                                                    <?= error('keys_collect_date') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="purchase_date" class="form-label">
                                                                        Date of
                                                                        Purchase <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="date"
                                                                        value="<?= old('purchase_date', $estateOwnerInfo['purchase_date']) ?>"
                                                                        id="purchase_date" autocomplete="off"
                                                                        class="form-control" name="purchase_date"
                                                                        required />
                                                                    <?= error('purchase_date') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="purchase_price" class="form-label">
                                                                        Purchase price
                                                                        (GHS) <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="number"
                                                                        value="<?= old('purchase_price', $estateOwnerInfo['purchase_price']) ?>"
                                                                        id="purchase_price" autocomplete="off"
                                                                        placeholder="Enter purchase price"
                                                                        class="form-control" name="purchase_price"
                                                                        required />
                                                                    <?= error('purchase_price') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="lease_period" class="form-label">
                                                                        Lease Period
                                                                        (Years) <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="number"
                                                                        value="<?= old('lease_period', $estateOwnerInfo['lease_period']) ?>"
                                                                        id="lease_period" autocomplete="off"
                                                                        placeholder="Enter lease period"
                                                                        class="form-control" name="lease_period"
                                                                        required />
                                                                    <?= error('lease_period') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="unit_type" class="form-label">Unit
                                                                        Type/Property
                                                                        Category <span class="text-danger">*</span>
                                                                    </label>
                                                                    <select class="form-select"
                                                                        @change="unitTypeSelected" id="unit_type"
                                                                        name="unit_type" required>
                                                                        <option value="">Select</option>
                                                                        <?php foreach($unitTypes as $utype): ?>
                                                                        <option value="<?= $utype['name'] ?>"
                                                                            <?= $estateOwnerInfo['unit_type'] == $utype['name'] ? 'selected' : ' ' ?>>
                                                                            <?= $utype['name'] ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                    <?= error('unit_type') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" x-show="showApartmentInput">
                                                                <div class="form-group">
                                                                    <label for="apart_no" class="form-label">Apartment
                                                                        Number
                                                                        <span class="text-danger">*</span> </label>
                                                                    <input type="number"
                                                                        value="<?= old('apart_no', $estateOwnerInfo['apart_no']) ?>"
                                                                        id="apart_no" autocomplete="off"
                                                                        min="1" step="1"
                                                                        class="form-control"
                                                                        :class="{ 'required': showApartmentInput }"
                                                                        :required="showApartmentInput"
                                                                        name="apart_no" />
                                                                    <?= error('apart_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" x-show="showFlatInput">
                                                                <div class="form-group">
                                                                    <label for="unit_no" class="form-label">Unit
                                                                        Number/Flat
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>

                                                                    <input type="number" class="form-control"
                                                                        :class="{ 'required': showFlatInput }"
                                                                        name="unit_no" :required="showFlatInput"
                                                                        value="<?= old('unit_no', $estateOwnerInfo['unit_no']) ?>" />
                                                                    <?= error('unit_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" x-show="showCompoundInput">
                                                                <div class="form-group">
                                                                    <label for="compound_no"
                                                                        class="form-label">Compound Number
                                                                        <span class="text-danger">*</span> </label>
                                                                    <input type="number"
                                                                        value="<?= old('compound_no', $estateOwnerInfo['compound_no']) ?>"
                                                                        id="compound_no" autocomplete="off"
                                                                        min="1" step="1"
                                                                        class="form-control "
                                                                        :class="{ 'required': showCompoundInput }"
                                                                        :required="showCompoundInput"
                                                                        name="compound_no" />
                                                                    <?= error('compound_no') ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" x-show="showCompoundInput">
                                                                <div class="form-group">
                                                                    <label for="room_no" class="form-label">Room
                                                                        Number <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="number"
                                                                        value="<?= old('room_no', $estateOwnerInfo['room_no']) ?>"
                                                                        id="room_no" autocomplete="off"
                                                                        min="1" step="1"
                                                                        class="form-control"
                                                                        :class="{ 'required': showCompoundInput }"
                                                                        :required="showCompoundInput" name="room_no"
                                                                        :required="showCompoundInput" />
                                                                    <?= error('room_no') ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="box-footer">
                                                            <div class="d-flex justify-content-end align-items-center">
                                                                  <button type="submit" :disabled="disableButton"  class="btn btn-primary" :class="{ 'opacity50' : disableButton }">
                                                                    Save
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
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



    <!-- /.modal -->

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="./../../resources/js/int-tel-input.min.js"></script>
    <script src="./../../resources/assets/vendor_components/jquery-steps-master/build/jquery.steps.js"></script>
    <script src="./../../resources/assets/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js"></script>



    <script>
        var form = $(".validation-wizard").show();

        $.validator.addMethod("countryRequired", function(value, element) {
            console.log(value)
            return value.length > 0;
        }, "This field is required.");

        $.validator.addMethod("ghanaCardFormat", function(value, element) {
            let ghanaCardRegex = /^GHA-\d{9}-\d$/;
            let idType = document.querySelector('#id_type').value

            if (idType === 'Ghana Card') {

                return ghanaCardRegex.test(value)
            } else {
                return true
            }

        }, "Invalid Ghana Card format! Eg: GHA-123456789-0");

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "none",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Save"
            },
            onStepChanging: function(event, currentIndex, newIndex) {
                    return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                        currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                            .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                        form
                        .validate().settings.ignore = ":disabled,:hidden", form.valid())
                }

                ,
            onFinished: function(event, currentIndex) {
                // console.log(evnet);
                $('ul[aria-label=Pagination]').children().find('a');
                $(this).each(function() {
                    if ($(this).text() == 'Save') {
                        $(this).attr('href', '');
                        $(this).addClass('opacity50')
                    }
                });
                $(".validation-wizard").submit()

                // let submitBtn = $(this).find('')
                // swal("Your Form Submitted!", "Sed dignissim lacinia nunc. Curabitur tortor. Pellentesque nibh. Aenean quam. In scelerisque sem at dolor. Maecenas mattis. Sed convallis tristique sem. Proin ut ligula vel nunc egestas porttitor.");
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                },
                id_number: {
                    ghanaCardFormat: true
                },
                countryselect: {
                    ghanaCardFormat: true
                },



            }
        })
    </script>

    <!-- Personal Tab -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createpersonal', () => ({
                phoneNumber: '<?= old('phone', $owner['phone']) ?>',
                countryCode: '',
                responseMessage: '',
                showOtherTitle: <?= !in_array(old('owner_title', $owner['owner_title']), $ownerTitles) ? 'true' : 'false' ?>,
                errorMessage: '',
                disableButton: false,
                iti: null,
                init() {
                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    // Set initial phone number after initializing intlTelInput



                    this.countryCode = '<?= old('country_code', $owner['country_code']) ?>'
                    this.iti.setNumber(this.phoneNumber);

                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });

                    const countrySelect = new Choices('#country-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for country',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });

                    // Load  countries when the page load
                    fetch('../../includes/sys-admin/countries/getCountries.php')
                        .then(response => response.json())
                        .then(data => {

                            const countries = Object.values(data.data);

                            countries.forEach(country => {
                                countrySelect.setChoices([{
                                    value: country,
                                    label: country
                                }], 'value', 'label', false);
                            });

                            countrySelect.setChoiceByValue('<?= $owner['country'] ?>')

                        })
                        .catch(error => {
                            console.log(error)
                        });

                },
                validatePhoneNumber() {
                    const countryData = this.iti.getSelectedCountryData();
                    if (this.iti.isValidNumber() && countryData && countryData.dialCode) {

                        this.phoneNumber = this.iti.getNumber()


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

                        if (countryData.iso2 === 'gh') {
                            const dialCode = countryData.dialCode;
                            this.phoneNumber = this.phoneNumber.replace(`+${dialCode}`, '0').replace(
                                countryData.dialCode, '0')

                        }

                    }
                },

                idTypeSelected(e) {
                    let idNumber = document.querySelector('#id_number')

                    if (e.target.value === 'Ghana Card') {
                        idNumber.value = 'GHA-'

                    } else {
                        idNumber.value = ''
                    }

                    idNumber.focus()


                },


                otherNameSelected(e) {

                    if (e.target.value !== '' && e.target.value === 'Others') {
                        this.showOtherTitle = true
                    } else {
                        this.showOtherTitle = false
                        let otherTitle = document.querySelector('#other_title')
                        otherTitle.value = ''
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


    <!-- Region/Estate Select  -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('location', () => ({
                disableButton: false,
                init() {

                    const estateSelect = new Choices('#estate-select', {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for estate',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        allowHTML: true
                    });
                    const regionSelect = new Choices('#region-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for estate owner',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });




                    // Load the regions when the page loads
                    fetch('../../includes/sys-admin/regions/api/getRegionsApi.php')
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                data.data.forEach(region => {
                                    regionSelect.setChoices([{
                                        value: region.id,
                                        label: region.name
                                    }], 'value', 'label', false);
                                });

                                regionSelect.setChoiceByValue(<?= $estateOwnerInfo['region_id'] ?>)


                            } else {

                                console.log(data.error)
                            }
                        })
                        .catch(error => {
                            console.log(error)
                        });


                    // Load the selected estate when the page loads
                    fetch(
                            '../../includes/sys-admin/estate/api/getEstateCodeApi.php?id=<?= $estateOwnerInfo['estate_code_id'] ?>'
                        )
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {

                                estateSelect.clearStore()

                                let items = []
                                items.push(data.data)

                                estateSelect.setChoices(items.map(item => ({
                                    value: item.id,
                                    lable: item.name
                                })), 'value', 'lable', true);

                                estateSelect.setChoiceByValue(
                                    <?= $estateOwnerInfo['estate_code_id'] ?>)


                            } else {

                                console.log(data.error)
                            }
                        })
                        .catch(error => {
                            console.log(error)
                        });

                    // Add estates of a region when a region is selected
                    regionSelect.passedElement.element.addEventListener('change', function(event) {
                        const id = regionSelect.getValue(true)

                        // Load estates when a region is selected
                        fetch(
                                `../../includes/sys-admin/regions/api/getEstatesInRegionApi.php?id=${id}`
                            )
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    estateSelect.clearStore()

                                    const items = data.data

                                    estateSelect.setChoices(items.map(item => ({
                                        value: item.id,
                                        lable: item.name
                                    })), 'value', 'lable', true);


                                } else {

                                    console.log(data.error)
                                }
                            })
                            .catch(error => {
                                console.log(error)
                            });
                    });

                },

            }))
        })
    </script>

    <!-- Property Tab -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('property', () => ({
                showApartmentInput: false,
                showFlatInput: false,
                showCompoundInput: false,
                showBussCertInput: false,
                disableButton: false,

                unitTypeSelected(e) {
                    if (e.target.value === 'Apartment') {

                        this.showApartmentInput = true
                        this.showFlatInput = false
                        this.showCompoundInput = false

                    } else if (e.target.value === 'Compound') {

                        this.showCompoundInput = true
                        this.showApartmentInput = false
                        this.showFlatInput = false

                    } else if (e.target.value === 'Flat') {

                        this.showFlatInput = true
                        this.showCompoundInput = false
                        this.showApartmentInput = false

                    } else {

                        this.showFlatInput = false
                        this.showCompoundInput = false
                        this.showApartmentInput = false

                    }

                },

                validateInput(selector) {
                    let input = document.querySelector(`#${selector}`)

                    if (input.value < 1 || input.value % 1 !== 0) {
                        input.setCustomValidity('Please enter a positive number with no decimals')
                    } else {
                        input.setCustomValidity('')
                    }
                },


                fileTypeSelected(e) {


                    if (e.target.value == 1) {
                        this.showBussCertInput = true
                    } else {
                        this.showBussCertInput = false
                    }
                }
            }))
        })
    </script>

</body>

</html>

</html>
