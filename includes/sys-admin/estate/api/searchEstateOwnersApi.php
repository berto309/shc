<?php 

require_once './../searchEstateOwners.php';

// return as json
   header('Content-Type: application/json');

   $data = $estateOwners;

   $ownersApi = [];

   foreach ($data as $key => $owner) {
    $ownersApi[] = $owner;
   }

   echo json_encode($data);

