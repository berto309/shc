<?php 

require_once './../getNonRecurringBillTypes.php';

// return as json
   header('Content-Type: application/json');

   $data = $nonRecurringBillTypes;

   $nonRecurrBTypes = [];

   foreach ($data as $key => $btype) {
    $nonRecurrBTypes[] = $btype;
   }

   echo json_encode($data);

