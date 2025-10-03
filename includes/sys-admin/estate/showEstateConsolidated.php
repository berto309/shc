<?php
require_once '../../includes/class/Builder.php';


if(cannot(PAY_CONSOLIDATED_BILLS)) {
    
    // redirect to error 403 page if user does not have access rights/permission
    production() ? header('location: ' . '../../pages/errors/403.php') : header('location: ' . '../../../pages/errors/403.php');
    return;
  }


    $id = isset($_GET['id']) ? $_GET['id'] : false;;
    

    
    try {
        $queryBuilder = new Builder($db);      
        $estate = $queryBuilder->table('estates')->select('id')->where('account_no', $id)->select([
            'id',
            'estate_owner_id',
            'account_status',
            'account_no'
        ])->firstOrFail();
      
    } catch (Exception $e) {

        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
        
    }


    if($estate['account_status'] === 'Pending') {
        echo "<script>alert('Bill can not be generated for this property. Property status is Pending.'); window.location='../../../pages/estates/estates.php'</script>";
        return;
    } 

    if($estate['account_status'] === EXPIRED) {
        echo "<script>alert('Bill can not be generated for this property. Property status is Expired.'); window.location='../../../pages/estates/estates.php'</script>";
        return;
    } 


    try {
        
        $propertyOwnerQuery = new Builder($db);
       
        $estateOwnerInfo = $propertyOwnerQuery->table('estate_owners')
        ->where('estate_owners.id', $estate['estate_owner_id'])
        ->select(columns: [
            "id",
            "CONCAT(estate_owners.first_name, ' ' , estate_owners.other_names, ' ',  estate_owners.last_name) as client",
            "phone as client_contact"
        ])
        ->firstOrFail();

    } catch (\Exception $e) {
        // redirect to error 404 page if record is not found.
        header ('location: ' . '../../../pages/errors/404.php');
    }
    
    catch (\PDOException  $e) {
     if ($e->getCode() == '23000') {
         // Handle unique constraint violation
         $msg =  "Duplicate entry. Please enter unique values.";
         notify('danger', $msg);
     } else {

         // Handle other PDO exceptions
         $msg =  "Error: " . $e->getMessage();
      
         notify('danger', $msg);

     }
    }
 
