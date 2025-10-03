<?php 

require_once './../../services/getServiceForms.php';


// return as json
   header('Content-Type: application/json');
   echo json_encode($billingTypes);

