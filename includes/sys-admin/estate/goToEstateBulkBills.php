<?php
require_once('../../links/session.php');
require_once('../../function/functions.php');

    $acc_no = $_POST['acc_no'];
    $clientId = $_POST['client_id'];
    $estId = $_POST['estate_id'];
    $yearFrom = inputValue($_POST['year_from']);
    $yearTo = inputValue($_POST['year_to']);
    
   
    if(!isset($_POST['client_id']) && !isset($_POST['estate_id'])) {
        
       
       if(production()) {
            echo "<script>alert('Client or estate not selected!'); window.location='../../../pages/estates/view-estate.php?id=$acc_no'</script>";
       } else {
            echo "<script>alert('Client or estate not selected!'); window.location='/pages/estates/view-estate.php?id=$acc_no'</script>";
       }
       
        return;
    }


    
    if(!is_null($yearFrom) && !is_null($yearTo)) {
        if($yearFrom > $yearTo) {
          
         if(production()){
                echo "<script>alert('Bill Year From cannot be greater than Bill Year To'); window.location='../../../pages/estates/view-estate.php?id=$acc_no'</script>";
         } else {
                echo "<script>alert('Bill Year From cannot be greater than Bill Year To'); window.location='/pages/estates/view-estate.php?id=$acc_no'</script>";
         }
            return;
        }
    }   
     $_SESSION['client'] = $clientId;
     $_SESSION['estate'] = $estId;
      
     if(!isset($yearTo)) {
          
        if(production()){
              header ('location: ../../../pages/estates/show-estate-bulk-bills.php?id=' . $acc_no . '&from=' . $yearFrom);
        } else {
            header ('location: /pages/estates/show-estate-bulk-bills.php?id=' . $acc_no . '&from=' . $yearFrom);
        }
     } else {
       if(production()){
           
            header ('location: ../../../pages/estates/show-estate-bulk-bills.php?id=' . $acc_no . '&from=' . $yearFrom . '&to=' . $yearTo);
       } else {
            header ('location: /pages/estates/show-estate-bulk-bills.php?id=' . $acc_no . '&from=' . $yearFrom . '&to=' . $yearTo);
       }
     }
        
    



 
