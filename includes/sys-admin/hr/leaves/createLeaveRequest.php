<?php
require_once('../../../includes/links/session.php');
require_once('../../../includes/function/functions.php');
require_once('../../../includes/class/FormValidator.php');
require_once('../../../includes/class/Builder.php');
require_once('../../../includes/class/Date.php');


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
        $data = [
            'user_id' => inputValue($_POST['user_id']),
            'delegate_id' => inputValue($_POST['delegate_id']),
            'commence_date' => inputValue($_POST['commence_date']),
            'resume_date' => inputValue($_POST['resume_date']),
            'emerg_name' => inputValue($_POST['emerg_name']),
            'emerg_phone' => inputValue($_POST['emerg_phone']),
            'leave_type' => inputValue($_POST['leave_type']),
        ];

        $rules = [
            'user_id' => 'required',
            'delegate_id' => 'required',
            'commence_date' => 'required',
            'resume_date' => 'required',
            'emerg_name' => 'required',
            'emerg_phone' => 'required',
            'leave_type' => 'required'
        ];
    
        $customAttributes = [
            'user_id' => 'Employee',
            'delegate_id' => 'Forwarder/Delegation of Authority to',
            'days_requested' => 'days requested',
            'commence_date' => 'commence date',
            'emerg_name' => 'Emergency contact name',
            'emerg_phone' => 'Emergency contact phone'
        ];

    // Create validator instance
    $validator = new FormValidator(data: $data, rules: $rules, customAttributes: $customAttributes);

      // // Validate data
      if ($validator->validate()) {
                    // Validation passed, access validated data
                    $validatedData = $validator->getValidatedData();
            
                    // Proceed with further processing (e.g., saving to database)
            
                    $empQuery = new Builder($db);
                    $user = $empQuery->table('users')
                                    ->where('id', $validatedData['user_id'])
                                    ->select(['id', 'employee_type_id', 'department_id'])
                                    ->firstOrFail();
                
                    $validatedData['department_id'] = $user['department_id'];


                    $empTypeQuery = new Builder($db);
                    $empType = $empTypeQuery->table('employee_types')
                                        ->where('id', $user['employee_type_id'])
                                        ->select(['name', 'leave_days'])
                                        ->firstOrFail();

                    $daysUsedQuery = new Builder($db); 
                    $daysUsed = $daysUsedQuery->table('leave_requests')
                                ->where('user_id', $user['id'])
                                ->where('status', 'Approved')
                                ->where('YEAR(created_at)', '=', date('Y'))
                                ->sum('days_requested');

                    checkIfDiffInDaysLessThanOrEqualToLeaveTypeDays($validatedData, $empType, $validator);
                
                    checkIfLeaveDaysAreLeftForThisYear($daysUsed, $empType, $validator);

                    $diffInDays = (new Date($data['resume_date']))->diffInDays($data['commence_date']);
                    $validatedData['days_requested'] = $diffInDays;


                    $leaveRequestQuery = new Builder($db);
                    $leaveRequestQuery->table('leave_requests')->insert(data: $validatedData);

                    echo "<script>alert('Leave requested created!'); window.location='../../../../pages/admin/leave-requests.php'</script>";
                
            } else {

                // set old data to retrieve later if validation fails 
                setOldInput($_POST);

                // Validation failed, show errors in HTML form page               
                $_SESSION['errors'] = $validator->getErrors();
                
                // redirect back
                header ('location: '.$_SERVER['HTTP_REFERER']);

            }


  
}


function checkIfLeaveDaysAreLeftForThisYear(int $daysUsed, array $empType, $validator) {


    if($daysUsed > $empType['leave_days']){        
        
        $leaveDaysLeft = $empType['leave_days'] - $daysUsed;

        $msg = "This employee has used  {$daysUsed}/{$empType['leave_days']} days of {$empType['name']} requests for this year. {$leaveDaysLeft} days are left for this employee to use this leave. Please adjust the commencement and resumption date.";
        $validator->addCustomError(field: 'user_id', message: $msg);

        redirectBackWithErrors($validator->getErrors());

    }
}

function checkIfDiffInDaysLessThanOrEqualToLeaveTypeDays(array $data, array $empType, $validator) {


        $diffInDays = (new Date($data['resume_date']))->diffInDays($data['commence_date']);

 
        $selectedLeaveTypeDays = $empType['leave_days'];
 
        if ($diffInDays > $selectedLeaveTypeDays) {
             
            $msg = "The days between the start date and end date is greater than {$selectedLeaveTypeDays} days for {$empType['name']}";
            $validator->addCustomError(field: 'user_id', message: $msg);
            redirectBackWithErrors($validator->getErrors());
        }

   
}