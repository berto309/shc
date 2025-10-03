<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/setEstateFormData.php';
$title = 'Create Estate - SHC Office Automation System'; // title in <head></head> tag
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
                                    <div class="nav-link">Create Estate</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Create Estate</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <h4 class="box-title">Owner/Estate Infomation</h4>
                                    <h6 class="box-subtitle">Fill this form to assign a property/estate to a
                                        new/existing owner</h6>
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
                                <div class="box-body wizard-content">
                                    <form action="../../includes/sys-admin/estate/createEstate.php" method="post"
                                        enctype="multipart/form-data" class="validation-wizard wizard-circle">
                                        <!-- Step 1 -->
                                        <h6>Owner Info</h6>
                                        <section x-data="createpersonal" x-cloak>

                                            <div class="d-flex justify-content-end">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="user-select" class="form-label"> Estate owner
                                                        </label>
                                                        <select name="estate_owner_id" id="user-select"
                                                            class="form-control">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="owner_title" class="form-label">Title <span
                                                                class="text-danger">*</span> </label>
                                                        <select @change="otherNameSelected" class="form-select required"
                                                            id="owner_title" name="owner_title" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($ownerTitles as $title): ?>
                                                            <option value="<?= $title ?>"
                                                                <?= old('owner_title') === $title ? 'selected' : '' ?>>
                                                                <?= $title ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php if(old('other_title') !== ''): ?>
                                                <div x-show="showOtherTitle" class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="other_title" class="form-label"> Other Title<span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('other_title') ?>"
                                                            autofocus autocomplete="off" placeholder="Enter title"
                                                            class="form-control" :class="{ 'required': showOtherTitle }"
                                                            id="other_title" name="other_title" />
                                                        <?= error('owner_title') ?>
                                                    </div>
                                                </div>
                                                <?php endif ?>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="first_name" class="form-label"> First Name <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('first_name') ?>" autofocus
                                                            autocomplete="off" placeholder="Enter first name"
                                                            minlength="3" class="form-control required" id="first_name"
                                                            name="first_name" />
                                                        <?= error('first_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="last_name" class="form-label"> Last Name <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('last_name') ?>"
                                                            autocomplete="off" placeholder="Enter last name"
                                                            minlength="3" class="form-control required" id="last_name"
                                                            name="last_name" required />
                                                        <?= error('last_name') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="other_names" class="form-label"> Other Names
                                                        </label>
                                                        <input type="text" value="<?= old('other_names') ?>"
                                                            autocomplete="off" placeholder="Enter other names"
                                                            class="form-control" id="other_names"
                                                            name="other_names" />
                                                        <?= error('other_names') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="phone" class="form-label"> Phone <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="tel" x-ref="phoneInput" id="phone"
                                                            @input="validatePhoneNumber" value="<?= old('phone') ?>"
                                                            class="form-control required" id="phone"
                                                            name="phone" required />
                                                        <input type="hidden" name="phone" x-model="phoneNumber" />
                                                        <input type="hidden" name="country_code"
                                                            x-model="countryCode" />
                                                        <p class='text-danger mt-1' x-text="errorMessage"></p>
                                                        <?= error('phone') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="email-address" class="form-label"> E-mail <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="email" id="email-address"
                                                            value="<?= old('email') ?>" autocomplete="off"
                                                            placeholder="Enter email"
                                                            class="form-control required email" id="email-address"
                                                            name="email" required />
                                                        <?= error('email') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="notify_via" class="form-label"> Notify user via
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="notify_via"
                                                            name="notify_via" required>
                                                            <option value="">Select</option>
                                                            <option value="<?= EMAIL ?>"
                                                                <?= old('notify_via') === EMAIL ? 'selected' : '' ?>>
                                                                <?= EMAIL ?></option>
                                                            <option value="<?= SMS ?>"
                                                                <?= old('notify_via') === SMS ? 'selected' : '' ?>>
                                                                <?= SMS ?></option>
                                                            <option value="<?= BOTH ?>"
                                                                <?= old('notify_via') === BOTH ? 'selected' : '' ?>>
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
                                                            value="<?= old('ghana_post') ?>" autocomplete="off"
                                                            placeholder="Enter ghana post" class="form-control"
                                                            name="ghana_post" />
                                                        <?= error('ghana_post') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="countryselect" class="form-label">Select
                                                            Nationality country <span class="text-danger">*</span>
                                                        </label>
                                                        <select id="countryselect" class="form-control required"
                                                            value="<?= old('country') ?>" name="country"
                                                            required="true">
                                                            <option value="">Select</option>
                                                        </select>
                                                        <p id='natCountryError' class='text-danger'
                                                            style="display: none;">This field is required.</p>
                                                        <?= error('country') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="residential-address" class="form-label">
                                                            Residential Address <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" id="residential-address" name="address"
                                                            value="<?= old('address') ?>" autocomplete="off"
                                                            placeholder="Enter address"
                                                            class="form-control required" />
                                                        <?= error('address') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="id_type" class="form-label">ID Type </label>
                                                        <select @change="idTypeSelected" class="form-select"
                                                            id="id_type" name="id_type">
                                                            <option value="">Select</option>
                                                            <option value="Ghana Card"
                                                                <?= old('id_type') === 'Ghana Card' ? 'selected' : '' ?>>
                                                                Ghana Card</option>
                                                            <option value="Passport"
                                                                <?= old('id_type') === 'Passport' ? 'selected' : '' ?>>
                                                                Passport</option>
                                                        </select>
                                                        <?= error('id_type') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="id_number" class="form-label"> ID Number </label>
                                                        <input type="text" value="<?= old('id_number') ?>"
                                                            autocomplete="off" placeholder="Enter ID Number"
                                                            class="form-control" id="id_number" name="id_number" />
                                                        <?= error('id_number') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                        <!-- Step 2 -->
                                        <h6>Location Info</h6>
                                        <section x-data="location" x-cloak>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="region-select" class="form-label"> Region <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            value="<?= old('region_id') ?>" id="region-select"
                                                            name="region_id" required>
                                                            <option value="">Select</option>
                                                        </select>
                                                        <p id='regionError' class='text-danger'
                                                            style="display: none;">This field is required.</p>
                                                        <?= error('region_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="estate-select" class="form-label"> Estate Name
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            value="<?= old('estate_code_id') ?>" id="estate-select"
                                                            name="estate_code_id" required>
                                                            <option value="">Select</option>
                                                        </select>
                                                        <input type="hidden" name="estate_name" id="property"
                                                            value="" />
                                                        <p id='estateError' class='text-danger'
                                                            style="display: none;">This field is required.</p>
                                                        <?= error('estate_code_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="street_name" class="form-label"> Street Name
                                                        </label>
                                                        <input type="text" value="<?= old('street_name') ?>"
                                                            id="street_name" autocomplete="off"
                                                            placeholder="Enter Street name"
                                                            class="form-control required" name="street_name" />
                                                        <?= error('street_name') ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="street_number" class="form-label"> Street Number
                                                        </label>
                                                        <input type="text" value="<?= old('street_number') ?>"
                                                            id="street_number" autocomplete="off"
                                                            placeholder="Enter Street number"
                                                            class="form-control required" name="street_number" />
                                                        <?= error('street_number') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="estate_gh_post" class="form-label"> Ghana Post
                                                            (GPS) </label>
                                                        <input type="text" value="<?= old('estate_gh_post') ?>"
                                                            id="estate_gh_post" autocomplete="off"
                                                            placeholder="Enter Ghana post address"
                                                            class="form-control" name="estate_gh_post" />
                                                        <?= error('estate_gh_post') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="estate_address" class="form-label"> Property
                                                            Address <span class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('estate_address') ?>"
                                                            id="estate_address" autocomplete="off"
                                                            placeholder="Enter property address"
                                                            class="form-control required" name="estate_address" />
                                                        <?= error('estate_address') ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="plot_no" class="form-label"> Plot Number <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('plot_no') ?>"
                                                            id="plot_no" autocomplete="off"
                                                            placeholder="Enter Street name"
                                                            class="form-control required" name="plot_no" />
                                                        <?= error('plot_no') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="block_no" class="form-label"> Block Number <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('block_no') ?>"
                                                            id="block_no" autocomplete="off"
                                                            placeholder="Enter Block number"
                                                            class="form-control required" name="block_no" />
                                                        <?= error('block_no') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="house_no" class="form-label"> House Number <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('house_no') ?>"
                                                            id="house_no" autocomplete="off"
                                                            placeholder="Enter Street number"
                                                            class="form-control required" name="house_no" />
                                                        <?= error('house_no') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                        <!-- Step 3 -->
                                        <h6>Property Info</h6>
                                        <section x-data="property" x-cloak>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="file_no" class="form-label"> File Number <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('file_no') ?>"
                                                            id="file_no" autocomplete="off"
                                                            placeholder="Enter File number"
                                                            class="form-control required" name="file_no" />
                                                        <?= error('file_no') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="property_img_path" class="form-label"> Upload
                                                            Picture of Property <span class="text-danger">*</span>
                                                        </label>
                                                        <input class="form-control " type="file"
                                                            name="property_img_path" class="required"
                                                            accept=".png,.jpeg,.jpg" id="property_img_path">
                                                        <span class="text-muted mt-1">Accepted file types:
                                                            .PNG,.JPEG,.JPG</span>
                                                        <?= error('property_img_path') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="document_file_path" class="form-label"> Document
                                                            File Upload <span class="text-danger">*</span> </label>
                                                        <input class="form-control " type="file"
                                                            name="document_file_path" class="required" accept=".pdf"
                                                            id="document_file_path">
                                                        <span class="text-muted mt-1">Accepted file types: .PDF</span>
                                                        <?= error('document_file_path') ?>
                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="file_type_id" class="form-label">File Type <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select required" required
                                                            @change="fileTypeSelected" id="file_type_id"
                                                            name="file_type_id" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($fileTypes as $ftype): ?>
                                                            <option value="<?= $ftype['id'] ?>"><?= $ftype['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('file_type_id') ?>
                                                    </div>
                                                </div>

                                                <div class="col-md-4" x-show="showBussCertInput">
                                                    <div class="form-group">
                                                        <label for="buss_cert_no" class="form-label"> Bussiness Cert
                                                            Number <span class="text-danger">*</span> </label>
                                                        <input type="text" value="<?= old('buss_cert_no') ?>"
                                                            id="buss_cert_no"
                                                            placeholder="Enter bussiness cert number"
                                                            autocomplete="off" class="form-control required"
                                                            :class="{ 'required': showBussCertInput }"
                                                            name="buss_cert_no" :required="showBussCertInput" />
                                                        <?= error('buss_cert_no') ?>
                                                    </div>
                                                </div>




                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="property_type_id" class="form-label">Interest Type
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="property_type_id"
                                                            name="property_type_id" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($propertyTypes as $ptype): ?>
                                                            <option value="<?= $ptype['id'] ?>"><?= $ptype['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('property_type_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="property_use" class="form-label">Property Use
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="property_use"
                                                            name="property_use" required>
                                                            <option value="">Select</option>
                                                            <?php foreach($propertyUses as $puse): ?>
                                                            <option value="<?= $puse['name'] ?>"><?= $puse['name'] ?>
                                                            </option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('property_use') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="plot_size" class="form-label"> Plot Size <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('plot_size') ?>"
                                                            id="plot_size" autocomplete="off"
                                                            pattern="^\d+(?:\.\d{1,2})?$"
                                                            onblur=" this.parentNode.parentNode.style.backgroundColor=/^\d+(?:\.\d{1,2})?$/.test(this.value)?'inherit':'red'"
                                                            class="form-control required" name="plot_size" />
                                                        <?= error('plot_size') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="property_class_id" class="form-label">Property
                                                            Class <span class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="property_class_id"
                                                            name="property_class_id">
                                                            <option value="">Select</option>
                                                            <?php foreach($propertyClasses as $pclass): ?>
                                                            <option value="<?= $pclass['id'] ?>"><?= $pclass['name'] ?>
                                                                - GHS
                                                                <?= $pclass['rate'] ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('property_class_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="contract_type_id" class="form-label">Contract Type
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="contract_type_id"
                                                            name="contract_type_id">
                                                            <option value="">Select</option>
                                                            <?php foreach($contractTypes as $ctype): ?>
                                                            <option value="<?= $ctype['id'] ?>"
                                                                <?= $ctype['id'] === old('contract_type_id') ? 'selected' : '' ?>>
                                                                <?= $ctype['name'] ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <?= error('contract_type_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="commencement_date" class="form-label">
                                                            Commencement Date <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="date" value="<?= old('commencement_date') ?>"
                                                            id="commencement_date" autocomplete="off"
                                                            class="form-control required" name="commencement_date" />
                                                        <?= error('commencement_date') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="final_payment_date" class="form-label"> Date of
                                                            Final Payment <span class="text-danger">*</span> </label>
                                                        <input type="date" value="<?= old('final_payment_date') ?>"
                                                            id="final_payment_date" autocomplete="off"
                                                            class="form-control required" name="final_payment_date" />
                                                        <?= error('final_payment_date') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="keys_collect_date" class="form-label"> Date of
                                                            Collection of Keys <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="date" value="<?= old('keys_collect_date') ?>"
                                                            id="keys_collect_date" autocomplete="off"
                                                            class="form-control required" name="keys_collect_date" />
                                                        <?= error('keys_collect_date') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="purchase_date" class="form-label"> Date of
                                                            Purchase <span class="text-danger">*</span> </label>
                                                        <input type="date" value="<?= old('purchase_date') ?>"
                                                            id="purchase_date" autocomplete="off"
                                                            class="form-control required" name="purchase_date" />
                                                        <?= error('purchase_date') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="purchase_price" class="form-label"> Purchase price
                                                            (GHS) <span class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('purchase_price') ?>"
                                                            id="purchase_price" autocomplete="off"
                                                            placeholder="Enter purchase price"
                                                            class="form-control required" name="purchase_price" />
                                                        <?= error('purchase_price') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="lease_period" class="form-label"> Lease Period
                                                            (Years) <span class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('lease_period') ?>"
                                                            id="lease_period" autocomplete="off"
                                                            placeholder="Enter lease period"
                                                            class="form-control required" name="lease_period" />
                                                        <?= error('lease_period') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="unit_type" class="form-label">Unit Type/Property
                                                            Category <span class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            @change="unitTypeSelected" id="unit_type"
                                                            name="unit_type">
                                                            <option value="">Select</option>
                                                            <?php foreach($unitTypes as $utype): ?>
                                                            <option value="<?= $utype['name'] ?>"><?= $utype['name'] ?>
                                                            </option>
                                                            <?php endforeach;?>
                                                        </select>
                                                        <?= error('unit_type') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4" x-show="showApartmentInput">
                                                    <div class="form-group">
                                                        <label for="apart_no" class="form-label">Apartment Number
                                                            <span class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('apart_no') ?>"
                                                            id="apart_no" autocomplete="off" min="1"
                                                            step="1" class="form-control required"
                                                            :class="{ 'required': showApartmentInput }"
                                                            :required="showApartmentInput" name="apart_no" />
                                                        <?= error('apart_no') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4" x-show="showFlatInput">
                                                    <div class="form-group">
                                                        <label for="unit_no" class="form-label">Unit Number/Flat
                                                            Number <span class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('unit_no') ?>"
                                                            id="unit_no" autocomplete="off" min="1"
                                                            step="1" class="form-control required"
                                                            :class="{ 'required': showFlatInput }"
                                                            :required="showFlatInput" name="unit_no" />
                                                        <?= error('unit_no') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4" x-show="showCompoundInput">
                                                    <div class="form-group">
                                                        <label for="compound_no" class="form-label">Compound Number
                                                            <span class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('compound_no') ?>"
                                                            id="compound_no" autocomplete="off" min="1"
                                                            step="1" class="form-control required"
                                                            :class="{ 'required': showCompoundInput }"
                                                            :required="showCompoundInput" name="compound_no" />
                                                        <?= error('compound_no') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4" x-show="showCompoundInput">
                                                    <div class="form-group">
                                                        <label for="room_no" class="form-label">Room Number <span
                                                                class="text-danger">*</span> </label>
                                                        <input type="number" value="<?= old('room_no') ?>"
                                                            id="room_no" autocomplete="off" min="1"
                                                            step="1" class="form-control required"
                                                            :class="{ 'required': showCompoundInput }"
                                                            :required="showCompoundInput" name="room_no"
                                                            :required="showCompoundInput" />
                                                        <?= error('room_no') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                    </form>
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
    <!-- <script src="./../../resources/assets/js/pages/steps.js"></script>	 -->



    <script>
        var form = $(".validation-wizard").show();



        $.validator.addMethod("countryRequired", function(value, element) {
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


        $.validator.addMethod("plotSizeFormat", function(value, element) {
            let plotSizeFormat = /^\d+(?:\.\d{1,2})?$/;
            let idType = document.querySelector('#plot_size').value

            return plotSizeFormat.test(value)


        }, "Invalid Plot size ");




        $(".validation-wizard").steps({
                headerTag: "h6",
                bodyTag: "section",
                transitionEffect: "none",
                titleTemplate: '<span class="step">#index#</span> #title#',
                labels: {
                    finish: "Submit"
                },
                onStepChanging: function(event, currentIndex, newIndex) {
                        let estateSelect = document.querySelector('#estate-select').value
                        let regionSelect = document.querySelector('#region-select').value
                        let natCountry = document.querySelector('#countryselect').value


                        if (newIndex === 1) {

                            if (natCountry.length == 0) {
                                $("#natCountryError").show(); // Show error message
                                return false; // Prevent step change
                            } else {
                                $("#natCountryError").hide(); // Hide error message

                            }

                        }


                        if (currentIndex === 1) {

                            if (regionSelect.length == 0) {
                                $("#regionError").show(); // Show error message
                                return false; // Prevent step change
                            } else {
                                $("#regionError").hide(); // Hide error message

                            }
                            if (estateSelect.length == 0) {
                                $("#estateError").show(); // Show error message
                                return false; // Prevent step change
                            } else {
                                $("#estateError").hide(); // Hide error message

                            }

                        }



                        return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                            currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                                .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                            form
                            .validate().settings.ignore = ":disabled,:hidden", form.valid())
                    }

                    ,
                onFinished: function(event, currentIndex) {



                    if (!form.valid()) {
                        return false
                    }


                    $(".validation-wizard").submit()

                    let buttons = $('ul[aria-label=Pagination]').children().find('a');

                    if (buttons[2].text === 'Submit') {
                        let parentGenBill = buttons[2].parentElement
                        let childGenBill = buttons[2]

                        parentGenBill.remove()

                        $("<li>", {
                                "aria-disabled": "true"
                            })
                            .append($("<a>", {
                                href: "#finish",
                                role: "menuitem",
                                class: "bg-primary opacity50",
                                text: "Submit"
                            }))
                            .appendTo("ul[aria-label=Pagination]");


                    } else {
                        alert('Please click on Submit button')
                        return;
                    }


                }
            }),



            $(".validation-wizard").validate({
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
                    plot_size: {
                        plotSizeFormat: true
                    },




                }
            })
    </script>

    <!-- Personal Tab -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createpersonal', () => ({
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                showOtherTitle: false,
                errorMessage: '',
                iti: null,
                init() {
                    this.iti = intlTelInput(this.$refs.phoneInput, {
                        utilsScript: `./../../resources/js/utils.js`,
                        initialCountry: 'gh',
                        nationalMode: true,

                    });

                    const countryData = this.iti.getSelectedCountryData();
                    this.countryCode = countryData.iso2;
                    this.$refs.phoneInput.addEventListener('countrychange', () => {
                        this.validatePhoneNumber();

                        const countryData = this.iti.getSelectedCountryData();
                        this.countryCode = countryData.iso2;

                    });

                    const self = this;
                    const userSelect = new Choices('#user-select', {
                        removeItemButton: true,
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


                    const countrySelect = new Choices('#countryselect', {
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


                        })
                        .catch(error => {
                            console.log(error)
                        });

                    // Load the first 10 users when the page loads
                    fetch('../../includes/sys-admin/estate/api/getEstateOwnersLimitApi.php')
                        .then(response => response.json())
                        .then(data => {

                            data.forEach(user => {
                                userSelect.setChoices([{
                                    value: user.id,
                                    label: user.text
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });




                    // Search function to fetch users
                    const searchUsers = (query) => {
                        fetch(
                                `../../includes/sys-admin/estate/api/searchEstateOwnersApi.php?q=${query}`
                            )
                            .then(response => response.json())
                            .then(data => {
                                userSelect.clearChoices();
                                userSelect.setChoices(data, 'id', 'text', true);
                            });
                    };

                    // Debounce function to throttle search requests
                    const debounce = (func, delay) => {
                        let debounceTimer;
                        return function() {
                            const context = this;
                            const args = arguments;
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(() => func.apply(context, args), delay);
                        }
                    };

                    // Add event listener for searching users with debouncing
                    userSelect.passedElement.element.addEventListener('search', debounce(function(
                        event) {
                        if (event.detail.value.length >= 1) {
                            searchUsers(event.detail.value);
                        }
                    }, 500));


                    // Add event listener to get selected user
                    userSelect.passedElement.element.addEventListener('change', function(event) {
                        const id = userSelect.getValue(true)

                        fetch(
                                `../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`
                            )
                            .then(response => response.json())
                            .then(data => {

                                let otherTitle = document.querySelector('#other_title')
                                let ownerTitle = document.querySelector('#owner_title')
                                let firstName = document.querySelector('#first_name')
                                let otherNames = document.querySelector('#other_names')
                                let lastName = document.querySelector('#last_name')
                                let email = document.querySelector('#email-address')

                                let address = document.querySelector('#residential-address')
                                let country = document.querySelector('#country')
                                let ghanaPost = document.querySelector('#ghana_post')
                                let notifyVia = document.querySelector('#notify_via')
                                let idType = document.querySelector('#id_type')
                                let idNumber = document.querySelector('#id_number')

                                let titles = <?= json_encode($ownerTitles) ?>;


                                ownerTitle.value = titles.includes(data.owner_title) ? data
                                    .owner_title : 'Others'

                                if (titles.includes(data.owner_title)) {
                                    otherTitle.value = ''
                                    self.showOtherTitle = false
                                } else {
                                    self.showOtherTitle = true
                                    otherTitle.value = data.owner_title
                                }

                                firstName.value = data.first_name
                                otherNames.value = data.other_names
                                lastName.value = data.last_name
                                email.value = data.email
                                this.phoneNumber = data.phone
                                this.countryCode = data.country_code
                                self.iti.setNumber(this.phoneNumber);
                                address.value = data.address
                                countrySelect.setChoiceByValue(data.country)
                                ghanaPost.value = data.ghana_post
                                notifyVia.value = data.notify_via
                                idType.value = data.id_type
                                idNumber.value = data.id_number
                            })
                            .catch(error => {
                                console.log(error)
                            });
                    });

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

                idTypeSelected(e) {
                    let idNumber = document.querySelector('#id_number')

                    if (e.target.value === 'Ghana Card') {
                        idNumber.value = 'GHA-'

                    } else {
                        idNumber.value = ''
                    }

                    idNumber.focus()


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
                }

            }))
        })
    </script>


    <!-- Region/Estate Select  -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('location', () => ({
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

                            data.data.forEach(region => {
                                regionSelect.setChoices([{
                                    value: region.id,
                                    label: region.name
                                }], 'value', 'label', false);
                            });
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

                    // Get estate name when estate is  is selected
                    estateSelect.passedElement.element.addEventListener('change', function(event) {
                        const id = estateSelect.getValue()

                        document.querySelector('#property').value = id.label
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
