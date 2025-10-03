<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/role-access-constants.php'; // Includes Roles Access Rights
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/estate/setEstateFormData.php';
$title = 'Create Onetime Bill - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../billings/onetime-bill-generation.php">Onetime Bill
                                        Generation</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Create Onetime Bill</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Create Onetime Bill</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <h4 class="box-title">Onetime Bill Generation</h4>
                                    <h6 class="box-subtitle">Create or Search client/estate owner to generate a onetime
                                        bill for
                                        the given property</h6>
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
                                <div class="box-body wizard-content" x-data="createonetime" x-cloak>
                                    <form action="../../includes/sys-admin/billings/createOneTimeBill.php"
                                        method="post" class="validation-wizard wizard-circle">
                                        <!-- Step 1 -->
                                        <h6>Create/Search Client</h6>
                                        <section>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="user-select" class="form-label"> Estate owner <span
                                                                class="text-danger">*</span></label>
                                                        <select name="estate_owner_id" id="user-select"
                                                            value="<?= old('estate_owner_id') ?>"
                                                            class="form-control required" 
                                                            required>
                                                            <option value="">Select</option>
                                                        </select>
                                                        <p style="color: #EA4335;" x-text="ownerMessage"></p>
                                                        <?= error('estate_owner_id') ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="estate-select" class="form-label"> Estate Account
                                                            Number <span class="text-danger">*</span></label>
                                                        <select name="estate_id" id="estate-select"
                                                            value="<?= old('estate_id') ?>" class="form-select">
                                                            <option value="">Select</option>
                                                        </select>
                                                        <p id='estateError' class='text-danger' style="display: none;">
                                                            This field is required.</p>
                                                        <?= error('estate_id') ?>
                                                        <span class="text-muted">Lists active account
                                                            numbers when estate owner is selected.</span>

                                                    </div>
                                                </div>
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
                                                            autofocus autocomplete="off" @input="fillInClientDetails" placeholder="Enter title"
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
                                                        <input type="text" @input="fillInClientDetails" value="<?= old('first_name') ?>" autofocus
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
                                                        <input type="text" @input="fillInClientDetails" value="<?= old('last_name') ?>"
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
                                                        <input type="text" @input="fillInClientDetails" value="<?= old('other_names') ?>"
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
                                        <h6>Bill Type</h6>
                                        <section x-cloak>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="year_type" class="form-label">Billing Type <span
                                                                class="text-danger">*</span></label>
                                                        <select @change="billingTypeSelected"
                                                            class="form-select required" x-model="billing_type"
                                                            name="year_type" id="year_type">
                                                            <option value="">Select</option>
                                                            <option value="<?= NORMAL_BILL ?>"><?= NORMAL_BILL ?>
                                                            </option>
                                                            <option value="<?= FIXED_BILL ?>"><?= FIXED_BILL ?>
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="bill_year" class="form-label"> Bill Year <span
                                                                class="text-danger">*</span> </label>
                                                        <select class="form-select required"
                                                            @change="billYearSelected" x-model="bill_year"
                                                            id="bill_year" name="year">
                                                            <option value="">Select Year</option>
                                                            <?php generateBillYearRangeYears(); ?>
                                                        </select>

                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="bill-select" class="form-label">Service/Bill Types
                                                            <span class="text-danger">*</span> </label>
                                                        <select class="form-select required" id="bill-select"
                                                            name="billtypes[]" multiple required>
                                                            <option value="">Select Bill Type</option>
                                                        </select>
                                                        <p id="billerror" x-show="error" class="text-danger"
                                                            x-text="error"></p>
                                                    </div>
                                                </div>
                                            </div>



                                        </section>
                                        <!-- Step 3 -->
                                        <h6>Summary</h6>
                                        <section x-cloak>
                                            <div class="row">
                                                <p x-show="loading">Loading...</p>

                                                <div class="col-md-12">
                                                    <div>
                                                        <div class="row col-md-12">
                                                            <div class="my-4">
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <img src="../../resources/images/shc.png-removebg-preview.png"
                                                                            style="width:240px; height:208px;"
                                                                            alt="shc logo">
                                                                    </div>

                                                                    <div class="flex-grow-1 text-center">
                                                                        <h1 style="color: #C81E1E;"
                                                                            class="display-4 fw-bold">STATE HOUSING
                                                                            COMPANY LTD.</h1>
                                                                        <div class="d-flex justify-content-center">
                                                                            <div>
                                                                                <p class="text-dark h4 fw-semibold">
                                                                                    Ring
                                                                                    Road West, Adjacent To Barclays Bank
                                                                                </p>
                                                                                <p class="text-dark h4 fw-semibold">
                                                                                    P.O.
                                                                                    Box 2753, ACCRA Tel: 0302 221 422 /
                                                                                    Fax:
                                                                                    221402 / 234749</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <p class="mt-2 h5 text-dark fw-medium text-center">BILL
                                                                    SUMMARY</p>

                                                            </div>

                                                            <div class="col-md-12"
                                                                x-show="consolidatedSummary.length > 0">

                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-striped">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="white-space: nowrap">
                                                                                    No</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Year</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Amount (GHS)</th>
                                                                                <th x-show="billing_type === '<?= FIXED_BILL ?>'"
                                                                                    style="white-space: nowrap"
                                                                                    class="hide-on-print">
                                                                                    Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <template
                                                                                x-for="bill,i in consolidatedSummary"
                                                                                :key="i">
                                                                                <tr>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="i + 1">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="bill.bill_type">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;">
                                                                                        <span
                                                                                            x-text="bill.bill_year"></span>
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;">
                                                                                        <span :id="`amt-${i + 1}`"
                                                                                            x-text="formatAmount(bill.outstanding_amount)"></span>
                                                                                        <input :id="`input-${i + 1}`"
                                                                                            x-model="bill.outstanding_amount"
                                                                                            type="number"
                                                                                            min="1"
                                                                                            class="form-control"
                                                                                            required
                                                                                            @keydown.enter="updateBill(bill, i)" />
                                                                                        <p class="text-danger"
                                                                                            :id="`error-${i + 1}`"></p>
                                                                                    </td>

                                                                                    <td x-show="billing_type === '<?= FIXED_BILL ?>'"
                                                                                        style="white-space: nowrap;"
                                                                                        class="hide-on-print">
                                                                                        <div
                                                                                            class="d-flex align-items-center gap-2">
                                                                                            <button
                                                                                                class="btn btn-info btn-sm"
                                                                                                type="button"
                                                                                                :id="`edit-${i + 1}`"
                                                                                                @click="showBill(bill, i)"
                                                                                                title="Edit">Edit</button>
                                                                                            <button
                                                                                                class="btn btn-success btn-sm"
                                                                                                type="button"
                                                                                                :id="`save-${i + 1}`"
                                                                                                :data-id="i"
                                                                                                @click="updateBill(bill, i)"
                                                                                                title="Edit">Save</button>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            </template>
                                                                            <tr
                                                                                x-show="consolidatedErrorMessage.length > 0">
                                                                                <td colspan="5" class="text-center"
                                                                                    x-text="consolidatedErrorMessage">
                                                                                </td>
                                                                            </tr>
                                                                            <tr x-show="consolidatedTotal > 0">
                                                                                <td colspan="3" class="text-end">
                                                                                    Total (GHS)</td>
                                                                                <th colspan="2"
                                                                                    x-text="formatAmount(consolidatedTotal)">
                                                                                </th>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <p id='alertError' class='text-danger pull-right'
                                                                    style="display: none;">
                                                                    Please save all bill amounts before generating
                                                                    bills.</p>
                                                            </div>

                                                        </div>
                                                        <!-- <dl class="dl-horizontal">
                                                            <dt style="text-align: left;">Bill Type</dt>
                                                            <dd id="desc-billtype"></dd>
                                                            <dt style="text-align: left;">Bill Sub Category</dt>
                                                            <dd>N/A</dd>
                                                            <dt style="text-align: left;">Fee</dt>
                                                            <dd x-text="`GHS ${billingSummary.bill_fee}`"></dd>
                                                        </dl> -->
                                                    </div>

                                                </div>

                                                <div id="print-bill" style="display: none;" class="col-md-12">
                                                    <div>
                                                        <div class="row col-md-12">
                                                            <div class="my-4">
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <img src="../../resources/images/shc.png-removebg-preview.png"
                                                                            style="width:240px; height:208px;"
                                                                            alt="shc logo">
                                                                    </div>

                                                                    <div class="flex-grow-1 text-center">
                                                                        <h1 style="color: #C81E1E;"
                                                                            class="display-4 fw-bold">STATE HOUSING
                                                                            COMPANY LTD.</h1>
                                                                        <div class="d-flex justify-content-center">
                                                                            <div>
                                                                                <p class="text-dark h4 fw-semibold">
                                                                                    Ring
                                                                                    Road West, Adjacent To Barclays Bank
                                                                                </p>
                                                                                <p class="text-dark h4 fw-semibold">
                                                                                    P.O.
                                                                                    Box 2753, ACCRA Tel: 0302 221 422 /
                                                                                    Fax:
                                                                                    221402 / 234749</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <p class="mt-2 h5 text-dark fw-medium text-center">
                                                                    BILLS
                                                                    SUMMARY</p>

                                                            </div>

                                                            <div class="col-md-12"
                                                                x-show="consolidatedSummary.length > 0">

                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-striped">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="white-space: nowrap">
                                                                                    No</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Year</th>
                                                                                <th style="white-space: nowrap">
                                                                                    Bill Amount (GHS)</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <template
                                                                                x-for="bill,i in consolidatedSummary"
                                                                                :key="i">
                                                                                <tr>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="i + 1">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap; text-transform: uppercase"
                                                                                        x-text="bill.bill_type">
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;">
                                                                                        <span
                                                                                            x-text="bill.bill_year"></span>
                                                                                    </td>
                                                                                    <td style="white-space: nowrap;">
                                                                                        <span
                                                                                            x-text="formatAmount(bill.outstanding_amount)"></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </template>
                                                                            <tr
                                                                                x-show="consolidatedErrorMessage.length > 0">
                                                                                <td colspan="5" class="text-center"
                                                                                    x-text="consolidatedErrorMessage">
                                                                                </td>
                                                                            </tr>
                                                                            <tr x-show="consolidatedTotal > 0">
                                                                                <td colspan="3" class="text-end">
                                                                                    Total (GHS)</td>
                                                                                <th colspan="2"
                                                                                    x-text="formatAmount(consolidatedTotal)">
                                                                                </th>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <!-- <dl class="dl-horizontal">
                                                            <dt style="text-align: left;">Bill Type</dt>
                                                            <dd id="desc-billtype"></dd>
                                                            <dt style="text-align: left;">Bill Sub Category</dt>
                                                            <dd>N/A</dd>
                                                            <dt style="text-align: left;">Fee</dt>
                                                            <dd x-text="`GHS ${billingSummary.bill_fee}`"></dd>
                                                        </dl> -->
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
                autoFocus: true,
                titleTemplate: '<span class="step">#index#</span> #title#',
                labels: {
                    finish: "Generate Bill",
                },
                onStepChanging: function(event, currentIndex, newIndex) {
                        let estateSelect = document.querySelector('#estate-select').value
                        let natCountry = document.querySelector('#countryselect').value
                        let billType = document.querySelector('#bill-select').value
                        let userSelect = document.querySelector('#user-select').value

                        let ownerEmail = document.querySelector('#email-address')
                        let ownerPhone = document.querySelector('#phone')
                        let ownerAddress = document.querySelector('#residential-address')
                        let ownerCountry = document.querySelector('#countryselect')
                        let ownerghPost = document.querySelector('#ghana_post')
                        let ownerNotifyVia = document.querySelector('#notify_via')
                        let ownerIdType = document.querySelector('#id_type')
                        let ownerIdNumber = document.querySelector('#id_number')



                        if (natCountry.length == 0) {

                            if (newIndex === 1) { // Validate Step 1

                                if (natCountry.length == 0) {
                                    $("#natCountryError").show(); // Show error message
                                    return false; // Prevent step change
                                } else {
                                    $("#natCountryError").hide(); // Hide error message
                                    return true; // Allow step change
                                }

                            }

                        } else {
                            $("#natCountryError").hide(); // Hide error message
                        }

                        if (currentIndex === 0) {

                            if (userSelect.length > 0) {

                                if (estateSelect.length == 0) {
                                    $("#estateError").show(); // Show error message
                                    return false; // Prevent step change
                                } else {
                                    $("#estateError").hide(); // Hide error message
                                    return true; // Allow step change
                                }
                            }


                        }

                        if (currentIndex === 1) {
                            if ($('#billerror').text().length > 0) return false;

                        }









                        return currentIndex > newIndex || (
                            currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                                .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                            form
                            .validate().settings.ignore = ":disabled,:hidden", form.valid())



                    }

                    ,
                onFinished: function(event, currentIndex) {


                    let saveBtns = Array.from(document.querySelectorAll('[id^="save-"]'))
                        .filter(el => el.style.display !== 'none');



                    if (saveBtns.length > 0) {
                        $("#alertError").show(); // Show error message
                        return false; // Prevent step change
                    } else {
                        $("#alertError").hide(); // Hide error message

                    }

                    if (!form.valid()) {
                        return false
                    }





                    $(".validation-wizard").submit()

                    let buttons = $('ul[aria-label=Pagination]').children().find('a');

                    if (buttons[2].text === 'Generate Bill') {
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
                                text: "Generate Bill"
                            }))
                            .appendTo("ul[aria-label=Pagination]");


                    } else {
                        alert('Please click on Generate Bill button')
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
                    countryselect: {
                        required: true
                    }




                }
            })
    </script>


    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createonetime', () => ({
                showOtherTitle: false,
                systemError: '',
                singleYearSelected: true,
                yearRangeSelected: false,
                consolidatedTotal: 0,
                consolidatedSummary: [],
                adding: false,
                editing: false,
                updating: false,
                billIndex: null,
                summary: [],
                client_name: null,
                error: null,
                showActions: false,
                errorMessage: '',
                consolidatedErrorMessage: '',
                validateConsolidatedBills: true,
                bill_amount: null,
                year_from: null,
                year_to: null,
                billSelectChoice: null,
                phoneNumber: '',
                countryCode: '',
                responseMessage: '',
                estatesFound: false,
                errorMessage: '',
                client_id: null,
                estate_id: null,
                loading: false,
                billTypes: [],
                bill_type: null,
                ownerMessage: '',
                bill_year: '',
                billing_type: '',
                billingSummary: {
                    client: null,
                    bill_type: null,
                    bill_fee: null,
                    sub_category: 'N/A',
                    phone: null,
                    account_no: null
                },
                currentDate: '<?= (new DateTime())->format('d-m-Y') ?>',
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

                    const estateSelect = new Choices('#estate-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for account no',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });


                    const billSelect = new Choices('#bill-select', {
                        removeItemButton: true,
                        searchResultLimit: 10,
                        renderChoiceLimit: 10,
                        duplicateItemsAllowed: false,
                        noResultsText: 'No results found',
                        noChoicesText: 'No choices to choose from',
                        itemSelectText: 'Select',
                        searchPlaceholderValue: 'Search for bill type',
                        placeholder: true,
                        placeholderValue: 'Select',
                        shouldSort: false,
                        searchFloor: 1,
                        allowHTML: true
                    });

                    self.billSelectChoice = billSelect

                    // Add event listener when dropdown is selected 
                    billSelect.passedElement.element.addEventListener('showDropdown', function(event) {

                        if (self.bill_year === '' || self.bill_year === null) {
                            alert('Please select bill year');
                            return;
                        }
                    })

                    // Add event listener to get the selected bill types
                    billSelect.passedElement.element.addEventListener('addItem', function(event) {


                        if (event.target.hasAttribute('multiple')) {

                            id = event.detail.value

                            const selectedBillTypes = billSelect.getValue(true)

                            self.billTypes = selectedBillTypes


                            self.summary.push({
                                id: id,
                                bill_type: event.detail.label,
                                bill_year: self.bill_year,
                                year_type: '<?= SINGLE_YEAR ?>',
                                estate_owner_id: self.client_id,
                                billing_type: self.billing_type,
                                bill_amt: null,
                                year_from: null,
                                year_to: null,
                                client: self.client_name,
                                client_contact: self.client_contact,
                            })


                            if (self.billing_type === '<?= FIXED_BILL ?>') {
                                self.adding =
                                    true // set add to true to handle actions buttons for fixed bills
                            }

                            self.$nextTick(() => self.getConsolidatedBills())



                        }


                    });

                    // Add event listener to get the selected bill types
                    billSelect.passedElement.element.addEventListener('removeItem', function(event) {
                        if (event.target.hasAttribute('multiple')) {

                            const selectedBillTypes = billSelect.getValue(true)

                            self.billTypes = selectedBillTypes

                            const index = self.summary.findIndex(item => item.id === event
                                .detail.value)
                            if (index !== -1) {
                                self.summary.splice(index, 1)
                            }


                            self.getConsolidatedBills()

                        }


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


                    // Load  bill types when the page load
                    fetch(
                            '../../includes/sys-admin/billings/bill-types/api/getConsolidatedBillTypesApi.php'
                        )
                        .then(response => response.json())
                        .then(data => {



                            data.data.forEach(bill => {
                                billSelect.setChoices([{
                                    value: bill.id,
                                    label: bill.name
                                }], 'value', 'label', false);
                            });
                        })
                        .catch(error => {
                            console.log(error)
                        });


                    // Add event listener to get selected user
                    userSelect.passedElement.element.addEventListener('change', function(event) {
                        const id = userSelect.getValue(true)

                        fetch(
                                `../../includes/sys-admin/estate/api/getEstateOwnerApi.php?id=${id}`
                            )
                            .then(response => response.json())
                            .then(data => {

                                self.client_id = data.id

                                let otherTitle = document.querySelector('#other_title')
                                let ownerTitle = document.querySelector('#owner_title')
                                let firstName = document.querySelector('#first_name')
                                let otherNames = document.querySelector('#other_names')
                                let lastName = document.querySelector('#last_name')
                                let email = document.querySelector('#email-address')
                                let phone = document.querySelector('#phone')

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

                                let setTitle = ownerTitle.value === 'Others' ? otherTitle.value : ownerTitle
                              
                                self.client_name =
                                    `${setTitle} ${firstName.value} ${otherNames.value} ${lastName.value}`
                                self.client_contact = phone.value

                                self.fillInClientDetails()

                                estateSelect.clearStore()


                                fetch(
                                        `../../includes/sys-admin/estate/api/getClientEstatesApi.php?id=${id}`
                                    )
                                    .then(response => response.json())
                                    .then(data => {



                                        estateSelect.clearStore()

                                        data.forEach(est => {
                                            estateSelect.setChoices([{
                                                value: est.id,
                                                label: `${est.account_no} - ${est.estate_name}`
                                            }], 'value', 'label', false);
                                        });

                                        if (data.length == 0) {
                                            alert(
                                                'Selected estate owner has no active property account numbers'
                                            )
                                        }


                                    })
                                    .catch(error => {
                                        console.log(error)
                                    });

                            })
                            .catch(error => {
                                console.log(error)
                            });
                    });


                    // Add event listener to get the selected estatea account no  
                    estateSelect.passedElement.element.addEventListener('change', function(event) {

                        const id = estateSelect.getValue(true)
                        self.estate_id = id

                    });

                    // // Add event listener to get the selected bill type 
                    // billSelect.passedElement.element.addEventListener('change', function(event) {

                    //     const btype = billSelect.getValue()
                    //     const id = btype.value



                    //     self.billTypeSelected(id)

                    // });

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

                showBill(bill, index) {
                    id = index + 1

                    this.editing // enable editing
                    let editBtn = document.querySelector(`#edit-${id}`)
                    let saveBtn = document.querySelector(`#save-${id}`)
                    let inputAmt = document.querySelector(`#input-${id}`)
                    let amtText = document.querySelector(`#amt-${id}`)

                    editBtn.style.display = 'none' // hide edit button
                    saveBtn.style.display = 'block' // show save button
                    inputAmt.style.display = 'block' // show input amt
                    saveBtn.style.disabled = false // disable save button
                    saveBtn.style.opacity = '100%' // unblur save button
                    amtText.style.display = 'none' // hide amt text
                    inputAmt.focus()
                    this.editing = false // disable editing
                },

                updateBill(bill, index) {


                    this.updating = true
                    let id = index + 1;
                    this.billIndex = id;

                    let inputAmts = document.querySelector(`#input-${id}`)

                    if (index != -1) {
                        this.summary[index].bill_amt = bill.outstanding_amount

                    } else {
                        alert('Bill not found');
                        return;
                    }


                    this.getConsolidatedBills()

                },

                handleActionsButtonWhenAdding(id) {

                    let editBtn = document.querySelector(`#edit-${id}`)
                    let saveBtn = document.querySelector(`#save-${id}`)
                    let amtText = document.querySelector(`#amt-${id}`)

                    // when adding new bill

                    amtText.style.display = 'none' // hide amt in text 
                    amtText.innerHTML = '';
                    editBtn.style.display = 'none' // hide edit button
                    saveBtn.style.display = 'block' // show save button

                },

                handleActionsButtonWhenUpdating(id) {

                    let editBtn = document.querySelector(`#edit-${id}`)
                    let saveBtn = document.querySelector(`#save-${id}`)
                    let amtText = document.querySelector(`#amt-${id}`)
                    let inputAmt = document.querySelector(`#input-${id}`)

                    // when updating bill
                    editBtn.style.display = 'block'
                    saveBtn.style.display = 'none'
                    amtText.style.display = 'block' // hide amt in text 
                    inputAmt.style.display = 'none'

                },

                fillInClientDetails() {
                    let otherTitle = document.querySelector('#other_title')
                    let ownerTitle = document.querySelector('#owner_title')
                    let firstName = document.querySelector('#first_name')
                    let otherNames = document.querySelector('#other_names')
                    let lastName = document.querySelector('#last_name')

                    let setTitle = ownerTitle.value === 'Others' ? otherTitle.value : ownerTitle.value

                    this.client_name =
                        `${setTitle} ${firstName.value} ${otherNames.value} ${lastName.value}`

                    
                },

                async getConsolidatedBills() {


                    if (this.validateConsolidatedBills) {

                        // if (this.billTypes.length === 0) {

                        //     alert('Select any service or bill type');
                        //     return;

                        // }

                        if (this.bill_year === '' || this.bill_year === null) {
                            alert('Please select bill year')
                            return;
                        }
                    }


                    let amt = this.amount ?? 0

                    let estOwner = this.client_id



                    const data = {
                        amount: amt,
                        total_outstand: this.totalOutStand,
                        billIds: this.billTypes,
                        estate_owner_id: this.client_id,
                        estate_id: this.estate_id,
                        bill_year: this.bill_year,
                        summary: this.summary
                    }

                    this.error = ''
                    this.errorMessage = ''
                    this.isBillsLoading = false
                    await fetch(
                            `../../includes/sys-admin/billings/payments/getConsolidatedBillsSummary.php`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(data)
                            })
                        .then(response => response.json())
                        .then(data => {

                            if (data.success) {


                                this.consolidatedSummary = data.data.consolidated_bills
                                this.errorMessage = ''

                                this.consolidatedTotal = data.amount


                            } else {
                                this.consolidatedSummary = []
                                this.errorMessage = data.error
                                this.error = data.error
                                this.consolidatedTotal = 0

                            }


                        })
                        .then(data => {

                            let billsLength = this.summary.length
                            if (this.billing_type === '<?= FIXED_BILL ?>') {

                                if (this.adding) {

                                    // hide edit button and show save button if billing type is fixed
                                    this.handleActionsButtonWhenAdding(billsLength)
                                    this.adding = false
                                } else if (this.updating) {

                                    const id = this.billIndex


                                    this.handleActionsButtonWhenUpdating(id)
                                    this.updating = false
                                }

                            } else {

                                let saveBtns = Array.from(document.querySelectorAll(
                                        '[id^="save-"]'))
                                    .filter(el => /^\d+$/.test(el.id.split('save-')[1]));

                                let editBtns = Array.from(document.querySelectorAll(
                                        '[id^="edit-"]'))
                                    .filter(el => /^\d+$/.test(el.id.split('edit-')[1]));

                                let inputBtns = Array.from(document.querySelectorAll(
                                        '[id^="input-"]'))
                                    .filter(el => /^\d+$/.test(el.id.split('input-')[1]));

                                saveBtns.forEach(el => el.style.display = 'none')
                                editBtns.forEach(el => el.style.display = 'none')
                                inputBtns.forEach(el => el.style.display = 'none')

                            }
                        })
                        .catch(error => {
                            this.consolidatedSummary = []
                            this.message = ''
                            this.error = data.error

                            console.log(this.error);
                        })
                        .finally(() => this.isBillsLoading = false);
                },

                printBillSummary() {


                    const divContents = document.getElementById("print-bill").innerHTML;

                    const a = window.open("", "");
                    a.document.write(
                        '<link rel="icon" href="./../../resources/images/shc.png-removebg-preview.png">'
                    );
                    a.document.write(
                        '<title>Bill Summary</title>'
                    );
                    a.document.write(
                        '<link rel="stylesheet" href="../../resources/assets/css/vendors_css.css"><html>'
                    );
                    a.document.write("<body >");
                    a.document.write(divContents);
                    a.document.write("</body></html>");



                    a.document.close();


                    setTimeout(function() {
                        a.print()
                    }, 500)



                },

                billingTypeSelected(e) {

                    this.summary = [];
                    this.consolidatedSummary = []
                    this.billSelectChoice.removeActiveItems()


                },

                billYearSelected(e) {

                    this.bill_year = e.target.value

                },


                billTypeSelected(id) {
                    let owner = document.querySelector('#user-select')
                    // let billType = e.target.value
                    let billType = id
                    let client = owner.value
                    let estate = this.estate_id


                    // get bill summary data
                    this.loading = true
                    this.billingSummary = {}

                    if (owner && estate) {

                        fetch(
                                `../../includes/sys-admin/billings/api/getBillingSummaryApi.php?client_id=${client}&estate_id=${estate}&bill_type=${billType}`
                            )
                            .then(response => response.json())
                            .then(data => {

                                let otherTitle = document.querySelector('#other_title')
                                let firstName = document.querySelector('#first_name')
                                let otherNames = document.querySelector('#other_names')
                                let lastName = document.querySelector('#last_name')
                                let email = document.querySelector('#email-address')
                                let phone = document.querySelector('#phone')

                                let address = document.querySelector('#residential-address')
                                let country = document.querySelector('#country')
                                let ghanaPost = document.querySelector('#ghana_post')
                                let notifyVia = document.querySelector('#notify_via')
                                let idType = document.querySelector('#id_type')
                                let idNumber = document.querySelector('#id_number')

                                this.billingSummary = data

                                


                            })
                            .catch(error => {
                                console.log(error)
                            })
                        // .finally(error => this.loading = false)

                    } else {
                        // get bill type
                        fetch(
                                `../../includes/sys-admin/billings/bill-types/api/showBillTypeApi.php?id=${billType}`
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

                                let fullName =
                                    `${ownerTitle.value} ${firstName.value} ${otherNames.value} ${lastName.value}`
                                this.billingSummary.client = fullName
                                this.billingSummary.bill_type = data.data.name
                                this.billingSummary.bill_fee = data.data.fee



                            })
                            .catch(error => {
                                console.log(error)
                            })
                            .finally(error => this.loading = false)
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

                showAmtText(id) {
                    let input = document.querySelector(`input-${id}`)
                    return input.style.display === 'none'

                },

                formatAmount(amount) {
                    return Number(amount).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })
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

                    let clientPhone = this.phoneNumber
                    this.client_contact = clientPhone.replace('/[\s-]/g', '')

                }

            }))
        })
    </script>





</body>

</html>
