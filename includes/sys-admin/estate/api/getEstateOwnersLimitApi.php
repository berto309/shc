<?php 

require_once './../getEstateOwnersLimit.php';

// return as json
   header('Content-Type: application/json');

   $data = $estateOwners;

   $ownersApi = [];

   foreach ($data as $key => $owner) {
    $ownersApi[] = $owner;
   }

   echo json_encode($data);

