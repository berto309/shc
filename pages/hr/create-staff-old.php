<?php
include '../../includes/links/session.php'; // Includes Login Script
include '../../includes/links/config.php'; // Includes Login Script
require_once '../../includes/function/functions.php'; // Includes functions
require_once '../../includes/sys-admin/hr/staff/setStaffFormData.php'; // set staff data
$title = 'Create Staff - SHC Office Automation System'; // title in <head></head> tag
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
                                    <a class="nav-link" href="./../hr/all-staffs.php">All Staffs</a>
                                </li>
                                <li class="nav-item">
                                    <div class="nav-link">Create Staff</div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-12 col-12">
                            <div class="box box-body">
                                <h4>
                                    <span class="text-uppercase">
                                        <b>Create Staff</b>
                                    </span>
                                    </h6>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="box" x-data="createstaff">
                                <form class="form" action="../../includes/sys-admin/hr/staff/createStaff.php"
                                    method="post" enctype="multipart/form-data">
                                    <div class="box-body">
                                        <h4 class="box-title text-info mb-0"><i class="ti-user me-15"></i>Staff Info
                                        </h4>
                                        <hr class="my-15">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="first_name" class="form-label">First Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="first_name" name="first_name"
                                                        value="<?= old('first_name') ?>" required autofocus
                                                        autocomplete="off" class="form-control"
                                                        placeholder="First Name">
                                                    <?= error('first_name') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="last_name" class="form-label">Last Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="last_name" name="last_name"
                                                        value="<?= old('last_name') ?>" required autofocus
                                                        autocomplete="off" class="form-control" placeholder="Last Name">
                                                    <?= error('last_name') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="other_names" class="form-label">Other Names</label>
                                                    <input type="text" id="other_names" name="other_names"
                                                        value="<?= old('other_names') ?>" autofocus autocomplete="off"
                                                        class="form-control" placeholder="Other Names">
                                                    <?= error('other_names') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="phone" class="form-label">Phone <span
                                                            class="text-danger">*</span></label>
                                                    <input type="tel" type="phone" id="phone"
                                                        x-ref="phoneInput" id="phone" @input="validatePhoneNumber"
                                                        name="phone" value="<?= old('phone') ?>" required
                                                        class="form-control">
                                                    <input type="hidden" name="phone" x-model="phoneNumber" />
                                                    <input type="hidden" name="country_code" x-model="countryCode" />
                                                    <p class='text-danger mt-1' x-text="errorMessage"></p>
                                                    <?= error('phone') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email" class="form-label">E-mail <span
                                                            class="text-danger">*</span></label>
                                                    <input type="email" id="email" name="email"
                                                        value="<?= old('email') ?>" required autocomplete="off"
                                                        class="form-control" placeholder="E-mail">
                                                    <?= error('email') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="staff_no" class="form-label">Staff Number <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" type="staff_no" id="staff_no"
                                                        name="staff_no" value="<?= old('staff_no') ?>" required
                                                        autocomplete="off" class="form-control">
                                                    <?= error('staff_no') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="department" class="form-label">Department <span
                                                            class="text-danger">*</span></label>
                                                    <select id="department" name="department_id"
                                                        @change="getDepartmentPositions" class="form-control"
                                                        required>
                                                        <option value="">Select</option>
                                                        <?php foreach($departments as $depart): ?>
                                                        <option value="<?= $depart['id'] ?>"><?= $depart['name'] ?>
                                                        </option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('department_id') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="position" class="form-label">Position <span
                                                            class="text-danger">*</span></label>
                                                    <select id="position" name="position_id" class="form-control"
                                                        required>
                                                        <option value="">Select</option>
                                                        <template x-for="post in positions">
                                                            <option :value="post.id" x-text="post.name"></option>
                                                        </template>
                                                    </select>
                                                    <?= error('position_id') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="edu_level" class="form-label">Highest
                                                        Education Level <span class="text-danger">*</span></label>
                                                    <select id="edu_level" name="edu_level" class="form-control"
                                                        required>
                                                        <option value="">Select</option>
                                                        <?php foreach($eduLevels as $level): ?>
                                                        <option value="<?= $level ?>"
                                                            <?= old('edu_level') === $level ? 'selected' : '' ?>>
                                                            <?= $level ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('edu_level') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="birth_date" class="form-label">Date of Birth <span
                                                            class="text-danger">*</span></label>
                                                    <input type="date" type="birth_date" id="birth_date"
                                                        name="birth_date" value="<?= old('birth_date') ?>" required
                                                        class="form-control">
                                                    <?= error('birth_date') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="employee_type_id" class="form-label">Employee type
                                                        <span class="text-danger">*</span></label>
                                                    <select id="employee_type_id" name="employee_type_id"
                                                        class="form-control" required>
                                                        <option value="">Select</option>
                                                        <?php foreach($employeeTypes as $employeeType): ?>
                                                        <option value="<?= $employeeType['id'] ?>"
                                                            <?= old('employee_type_id') == $employeeType['id'] ? 'selected' : '' ?>>
                                                            <?= $employeeType['name'] ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('employee_type_id') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="employment_type_id" class="form-label">Employment type
                                                        <span class="text-danger">*</span></label>
                                                    <select id="employment_type_id" name="employment_type_id"
                                                        class="form-control" required>
                                                        <option value="">Select</option>
                                                        <?php foreach($employmentTypes as $empType): ?>
                                                        <option value="<?= $empType['id'] ?>"
                                                            <?= old('employment_type_id') == $empType['id'] ? 'selected' : '' ?>>
                                                            <?= $empType['name'] ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <?= error('employment_type_id') ?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="document_file_path" class="form-label"> Attachment
                                                        File Upload </label>
                                                    <input class="form-control" type="file"
                                                        name="document_file_path" accept=".pdf,.docx,.doc"
                                                        id="document_file_path">
                                                    <?= error('document_file_path') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="appoint_date" class="form-label">Date of Appointment
                                                        <span class="text-danger">*</span></label>
                                                    <input type="date" type="appoint_date" id="appoint_date"
                                                        name="appoint_date" value="<?= old('appoint_date') ?>"
                                                        required class="form-control">
                                                    <?= error('appoint_date') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="username" class="form-label">Username <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="username" name="username"
                                                        value="<?= old('username') ?>" required autofocus
                                                        autocomplete="off" class="form-control"
                                                        placeholder="Enter username">
                                                    <?= error('username') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="new_password" class="form-label">Password <span
                                                            class="text-danger">*</span></label>
                                                    <input type="password" id="new_password" name="password"
                                                        value="<?= old('password') ?>" x-model="password" required
                                                        autofocus autocomplete="off" class="form-control"
                                                        placeholder="Enter password">
                                                    <?= error('password') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="confirm_password" class="form-label">Confirm Password
                                                        <span class="text-danger">*</span></label>
                                                    <input type="password" id="confirm_password" name="password"
                                                        value="<?= old('confirm_password') ?>"
                                                        x-model="confirm_password" required autofocus
                                                        autocomplete="off" class="form-control"
                                                        placeholder="Confirm password">
                                                    <?= error('confirm_password') ?>
                                                    <span class="text-danger" x-show="hasError">New password and
                                                        confirm password do not match.</span>
                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                    <!-- /.box-body -->
                                    <div class="box-footer">
                                        <a href="javascript:history.go(-1)" type="button"
                                            class="btn btn-warning me-1">
                                            Cancel
                                        </a>
                                        <input type="submit" class="btn btn-primary"
                                            :disabled="errorMessage.length > 0 || hasError" value="Submit" />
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
        <?php include '../../layouts/admin/footer.php'; ?>

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>

    <!-- /.modal -->

    <!-- Page Content overlay -->
    <?php include '../../layouts/admin/scripts-new.php'; ?>
    <script src="./../../resources/js/choices.min.js"></script>
    <script src="../../resources/js/int-tel-input.min.js"></script>
    <script src="../../resources/js/components/createstaff.js"></script>

</body>

</html>
