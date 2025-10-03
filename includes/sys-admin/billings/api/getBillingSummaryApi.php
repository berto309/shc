<?php 

require_once './../getBillingSummary.php';

// return as json
   header('Content-Type: application/json');


   echo json_encode($data);

