<?php
require_once('../../links/session.php');
require_once('../../links/role-access-constants.php');
require_once('../../function/functions.php');
require_once('./../../../includes/links/connection.php');
require_once('../../class/FormValidator.php');
require_once('../../class/Date.php');
require_once('./../../../includes/class/Builder.php');
require_once('./../../../includes/class/FormValidator.php');
require_once('./../../../includes/class/CSVReader.php');

   // set header to return json
    header('Content-Type: application/json');

    $response = [
        'success' => false,
        'data' => [],
        'errors' => [],
        'error' => '',
        'message' => '',
        'stack_trace' => null
    ];

  

    
    if ($_SERVER['REQUEST_METHOD'] === "POST") {
       
      try {

          $name = basename($_FILES['file']['name']);
          $path = $_FILES['file']['tmp_name'];
          $ext = pathinfo($name, PATHINFO_EXTENSION);
          $size = $_FILES['file']['size'];

          if(cannot(CREATE_ESTATE_PROPERTY)){
             http_response_code(403);
             throw new Exception('Sorry, you are not authorized to perform this action');
          }

          if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
             http_response_code(422);
             throw new Exception('Error uploading file');
          }
           

          // if($size > 61440){
          //   http_response_code(422);
          //   throw new Exception('File size can not be larger than 60MB.');
          // }
          
          if (strtolower($ext) !== 'csv') {
                http_response_code(422);
                throw new Exception('Only CSV files are allowed');
          }

          $csvReader = new CSVReader(file: $path);

           $handle =  $csvReader->getHandledFile();
            
          if (!$handle) {
            http_response_code(500);
            throw new Exception('Unable to read uploaded file.');
          }

        

          $headers = [
              'Title','First_Name','Last_Name', 'Other_Names','Phone','Email','Ghana_Post', 'Country', 'Address', 'ID_Type','ID_Number',
              'Region_Code','Estate_Code', 'Estate_StreetName', 'Estate_StreetNumber', 'Estate_GhPost', 'Estate_Address','Plot_No','Block_No','Estate_House_No',
              'File_No','File_Type','Bussiness_CertNo', 'Interest_Type','Property_Use','Plot_Size', 'Property_Class','Contract_Type', 'Commencement_Date', 'Final_PaymentDate','Keys_Collect_Date',
              'Purchase_Date','Purchase_Price','Lease_Period', 'Unit_Type','Unit_No','Room_No','Compound_No','Apartment_No'
          ];


           // Interest Type is Property Type in estates DB
          // template column headers
          $columnHeaders = $headers;

          /**  
           * Account Status = 'Active'
           * Property_Use = 1
           * File_type = 1
           * Property Type = 1
           * Contract Type = 1
           * Property Category = 1
           * Property Class = 1
           * 
          **/
          

          $fileColumns = $csvReader->getColumnHeaders();
          
      
          foreach ($columnHeaders as $column) {
                if (!in_array($column, $fileColumns)) {
                    http_response_code(422);
                    fclose($handle);
                    throw new Exception("The column '{$column}' is missing or has been modified.");
                }
          }

         

            $rowCount = 0;
            $ownersBatch = [];
            $estatesBatch = [];
            $ownerEmailChecks = [];

          
           

            // all regions and estates codes/locations they are linked to
            $estCodeRegs = (new Builder($db))->table('regions')
                                            ->join(table: 'estate_codes', first: 'regions.id', operator: '=', second: 'estate_codes.region_id')
                                            ->select([
                                              'regions.code AS rcode', 
                                              'estate_codes.id as ecid', 
                                              'estate_codes.name as est_loc',
                                              'regions.name as region',
                                              'regions.id as regid', 
                                              'estate_codes.code as ecode'
                                              ])
                                            ->get();

            // get property classes
            $propertyClasses = (new Builder($db))->table('property_classes')->select(['id', 'name'])->get();

            // get file types
            $fileTypeQuery = new Builder($db);
            $fileTypes = $fileTypeQuery->table('file_types')->select(['id', 'name'])->get();

            // get property types
            $propertyTypeQuery = new Builder($db);
            $propertyTypes = $propertyTypeQuery->table('property_types')->select(['id', 'name'])->get();

            // get property categories
            $propertyCategoryQuery = new Builder($db);
            $propertyCategories = $propertyCategoryQuery->table('property_categories')->select(['id', 'name'])->get();

            // get contract types
            $contractTypeQuery = new Builder($db);
            $contractTypes = $contractTypeQuery->table('contract_types')->select(['id', 'name'])->get();
            
            $regionBuilder = new Builder($db);      
            $allRegions = $regionBuilder->table('regions')->select(['code'])->get();
            $regionCodes = array_column($allRegions, 'code');
            

            $estPropertyQuery = new Builder($db);      
            $allEstates = $estPropertyQuery->table('estate_codes')->select(['code'])->get();
            $estateCodes = array_column($allEstates, 'code');

         
            
           $groupedByRegion = array_reduce($estCodeRegs, function($result, $item){
                $result[$item['rcode']][] = $item;
                return $result;
            }, []);

            $regionEstateLookup = array_map(fn($lookups) => array_column($lookups, 'ecode'), $groupedByRegion);


            if ($propertyClasses === []) {
                http_response_code(422);
                throw new Exception('Please enter data at Settings => Property Classes => Create Prop Class to be used for lookup for incoming property class selected.');
            }   
            
            if ($regionCodes === []) {
                http_response_code(422);
                throw new Exception('Please enter data at Settings => Regions => Create Region to be used for lookup for incoming region code selected.');
            }                             
            
            if ($estateCodes === []) {
                http_response_code(422);
                throw new Exception('Please enter data at Settings => Estate Locations => Create Location to be used for lookup for incoming estate code selected.');
            }                             
                                                                                                                                  
           
            $rowIndex = 0;

            // set rules, custom messages, custom attributes

          
            
            foreach ($csvReader->readCsvRows() as  $data) {

                
                      foreach ($data as $key => $row) {
                        

                            $rowIndex++;
                        
                            // interestType is property type in DB
                            // unitType is property_category in DB
                          [
                            $ownerTitle, $firstName, $lastName,  $otherNames,  $phone, $email, $ghPost, $country, $address, $idType, $idNumber, 
                            $regionCode, $estateCode, $estateStreetName, $estateStreetNo,  $estateGhPost, $estateAddress, $plotNo, $blockNo,
                            $estateHouseNo, $fileNo,  $fileType, $bussCertNo, $interestType, $propertyUse, $plotSize, $propertyClass, $contractType,
                            $commenceDate, $finalPaymentDate, $keysCollectDate, $purchaseDate,  $purchasePrice, $leasePeriod, $unitType,
                            $unitNo, $roomNo, $compoundNo, $apartmentNo
                          ] = $row;

                        


                            $rules = [
                              'Title' => 'required|max:255',
                              'First_Name' => 'required|max:255',
                              'Last_Name' => 'required|max:255',
                              'Other_Names' => isset($otherNames) && !empty($otherNames) ? 'required|max:255' : '',
                              'Phone' => 'required|max:20',
                              'Email' => 'required|email|max:255',
                              'Ghana_Post' => isset($ghPost) && !empty($ghPost) ? 'required|max:255' : '',
                              'Country' => 'required|max:255',
                              'Address' => isset($address) && !empty($address) ? 'required|max:255' : '',
                              'ID_Type' => isset($idType) && !empty($idType) ? 'required|max:255' : '',
                              'ID_Number' => isset($idNumber) && !empty($idNumber) ? 'required|max:255' : '',
                              'Region_Code' =>  'required|max:5',
                              'Estate_Code' => 'required|max:5',
                              'Estate_StreetName' =>  isset($estateStreetName) && !empty($estateStreetName) ? 'required|max:255' : '',
                              'Estate_StreetNumber' =>  isset($estateStreetNo) && !empty($estateStreetNo) ? 'required|max:255' : '',
                              'Estate_GhPost' =>  isset($estateGhPost) && !empty($estateGhPost) ? 'required|max:255' : '',
                              'Estate_Address' => isset($estateAddress) && !empty($estateAddress) ? 'required|max:255' : '',
                              'Plot_No' =>  isset($plotNo) && !empty($plotNo) ? 'required|max:255' : '',
                              'Block_No' =>  isset($blockNo) && !empty($blockNo) ? 'required|max:255' : '',
                              'Estate_House_No' =>  isset($estateHouseNo) && !empty($estateHouseNo) ? 'required|max:255' : '',
                              // 'Account_No' => '',
                              'File_No' =>  isset($fileNo) && !empty($fileNo) ? 'required|max:255' : '',
                              // 'Account_Status' =>  '',
                              'File_Type' =>  'required|max:255',
                              'Bussiness_CertNo' =>  isset($bussCertNo) && !empty($bussCertNo) ? 'required|max:255' : '', // further validation on file type
                              'Interest_Type' =>  isset($interestType) && !empty($interestType) ? 'required|max:255' : '', // Interest type is Property Type in DB
                              'Property_Use' =>  isset($propertyUse) && !empty($propertyUse) ? 'required|max:255' : '',
                              'Plot_Size' =>  'required',
                              'Property_Class' =>  'required', // further check on selection on all types
                              'Contract_Type' =>  'required',
                              'Commencement_Date' =>   isset($commenceDate) && !empty($commenceDate) ? 'required|date|date_format:d-m-Y' : '',
                              'Final_PaymentDate' =>  isset($finalPaymentDate) && !empty($finalPaymentDate) ? 'required|date|date_format:d-m-Y' : '',
                              'Keys_Collect_Date' =>  isset($keysCollectDate) && !empty($keysCollectDate) ? 'required|date|date_format:d-m-Y' : '',
                              'Purchase_Date' =>  isset($purchaseDate) && !empty($purchaseDate) ? 'required|date|date_format:d-m-Y' : '',
                              'Purchase_Price' => 'required',
                              'Lease_Period' =>  'required',
                              'Unit_Type' =>  'required', // further validation on all types
                              'Unit_No' =>  '', // for now
                              'Room_No' => '',
                              'Apartment_No ' =>  '',
                              'Compound_No' =>  '',
                            ];


                           // Validtate each entry of data
                          $ruleKeys = array_keys($rules);
                          $rowData = array_combine($ruleKeys, $row);
                            
                            // Create validator instance
                            $validator = new FormValidator(data: $rowData, rules: $rules);
                            
                              
                            if (!$validator->validate() 
                              || !regionCodeExists($regionCode, $regionCodes, $validator, 'Estate_Region')
                              || !estateCodeExists($estateCode, $estateCodes, $validator, 'Estate_Code')
                              || !lookupForEstateCode($regionCode, $estateCode, $regionEstateLookup, $validator, 'Estate_Code')
                            ) {
                              // Validation failed. show errors
                              http_response_code(422);
                              $response['errors'] = $validator->getErrors();
                              throw new Exception("Errors at row $rowIndex");

                            }

                            
            
                        
                            // Collect unique users
                            if (!isset($ownerEmailChecks[$email])) {
                                $ownerEmailChecks[$email] = true; // placeholder
                            
                                $ownersBatch[] = [
                                  'owner_code' => generateShortId(),
                                  'owner_title' => $ownerTitle, 
                                  'first_name' => $firstName,
                                  'last_name' => $lastName,
                                  'other_names' => $otherNames,
                                  'phone' => $phone,
                                  'email' => $email, 
                                  'ghana_post' => $ghPost,
                                  'country' => $country,
                                  'address' => $address,
                                  'id_type' => $idType,
                                  'id_number' => $idNumber,
                                ];
                            }


                              
                              $yearsToAdd = $leasePeriod;

                              $formatPurchaseDate = date('Y-m-d', strtotime($purchaseDate));
                              $formattCommenceDate = date('Y-m-d', strtotime($commenceDate));
                              $formatKeyCollectDate = date('Y-m-d', strtotime($keysCollectDate));
                              $formatFinalPayDate = date('Y-m-d', strtotime($finalPaymentDate));
                              $renewalDate = date('Y-m-d', strtotime("+{$yearsToAdd} years", strtotime($formatPurchaseDate)));
                          
                        
                              
                              $estatesBatch[] = [     
                                  'email' => $email,    
                                  'region_id' =>  $regionCode,
                                  'estate_code_id' => $estateCode,
                                  'street_name' =>  $estateStreetName,
                                  'street_number' =>  $estateStreetNo,
                                  'estate_gh_post' =>  $estateGhPost,
                                  'estate_address' =>  $estateAddress,
                                  'plot_no' =>  $plotNo,
                                  'block_no' =>  $blockNo,
                                  'house_no' =>  $estateHouseNo,
                                  'account_no' => null,
                                  'file_no' =>  strlen($fileNo) > 0 ? $fileNo : null,
                                  'account_status' =>  ACTIVE,
                                  'file_type_id' =>  getFileTypeId($fileTypes, $fileType),
                                  'buss_cert_no' =>  $bussCertNo,
                                  'property_type_id' =>  getPropertyTypeId($propertyTypes, $interestType),
                                  'property_use' =>  $propertyUse,
                                  'plot_size' =>  $plotSize,
                                  'property_class_id' =>  getPropClassId($propertyClasses, $propertyClass),
                                  'contract_type_id' =>  getContractTypeId($contractTypes, $contractType),
                                  'commencement_date' =>  $formattCommenceDate,
                                  'final_payment_date' =>  $formatFinalPayDate,
                                  'keys_collect_date' =>  $formatKeyCollectDate,
                                  'purchase_date' =>  $formatPurchaseDate,
                                  'purchase_price' =>  $purchasePrice,
                                  'lease_period' =>  $leasePeriod,
                                  'unit_type' =>  $unitType,
                                  'unit_no' =>  strlen($unitNo) > 0 ? $unitNo : null,
                                  'room_no' =>  strlen($roomNo) > 0 ? $roomNo : null,
                                  'compound_no' =>  strlen($compoundNo) > 0 ? $compoundNo : null,
                                  'apart_no' =>  strlen($apartmentNo) > 0 ? $apartmentNo : null,
                                  'user_id' => $login_userid,
                                  'lease_expiry_date' => $renewalDate,
                                  'lease_renewal_date' => $renewalDate,
                            ];
                      }


                        
                        $estData = insertEstateOwners($db, $ownersBatch);

                        $ownersBatch = [];
                     
                        $estatesToInsert = prepareEstateBatch($db, $estatesBatch, $estCodeRegs);
                        
                        insertEstates($db, $estatesToInsert);
                        
                        $estatesBatch = [];

             
            }




          
           $response['success'] = true;
           $response['data'] = $data;
           $response['message'] = 'Importing estates successfull';

      } catch (\PDOException  $e) {
                if ($e->getCode() == '23000') {
                    $response['success'] = false;
                    $response['error'] = $e->getMessage();
                    $response['stack_trace'] = $e->getTrace();

                } else {
                  // dd($e->getMessage());
                   $response['success'] = false;
                   $response['error'] = $e->getMessage();
                   $response['stack_trace'] = $e->getTrace();
    

                } 

        } catch (\Exception $e) {
        
       
        $response['success'] = false;
        $response['error'] = $e->getMessage();
    

      }


        $data = $response; 
        echo json_encode($data);
        
        
    }
    

  




function insertEstateOwners(Database $db, array $estateOwners): void {
    if ($estateOwners !== []) {

      $ownerQuery = new Builder($db);
      $ownerQuery->table('estate_owners')->bulkInsert($estateOwners, insertIgnore: true);
    }
    
}


function insertEstates($db, array $estates): void {
    if ($estates !== []) {
      $estatesQuery = new Builder($db);
      $estatesQuery->table('estates')->bulkInsert($estates, insertIgnore: true);
    }

}


/**
 * Add estate_owner_id to estatesBatch data before insert
 */
function prepareEstateBatch(Database $db, array $estatesBatch,  array $estCodeRegs){
      
        // Fetch user IDs
      $emails = array_column($estatesBatch, 'email');
      $emailLists = (new Builder($db))->table('estate_owners')->whereIn('email', $emails)->select(['id', 'email'])->get();

      // we look for estates with regions in the db that already exists
      $estatesQueryRows = (new Builder($db))->table('estate_codes ec')
                                  ->join('estates e', 'ec.id', '=', 'e.estate_code_id')
                                  ->join('regions r', 'r.id', '=', 'e.region_id')
                                  ->orderBy('e.id', 'DESC')
                                  ->select(['e.account_no',  'r.code as rcode', 'ec.id as ecid',  'r.id as regid', 'ec.code as ecode', 'e.id as eid'])
                                  ->get();
                                  
      $uniqueEstateAccNos = getUniquesEstateAccNos($estatesQueryRows);

      

      $idMap = [];
      foreach ($emailLists as $user) {
          $idMap[$user['email']] = $user['id'];
      }


      $estAccDetails = getEstateDataWithAccNos($estatesBatch, $uniqueEstateAccNos, $estCodeRegs);
       
      // Attach user_id to each order
      $estatesToInsert = [];
      foreach ($estatesBatch as $esIndex => $est) {

        
             $estAccNo = $estAccDetails[$esIndex]['account_no'];
             $estRegId = $estAccDetails[$esIndex]['regid'];
             $estCodeId = $estAccDetails[$esIndex]['ecid'];

              
          if (isset($idMap[$est['email']])) {
              $estatesToInsert[] = [
                  'estate_owner_id' => $idMap[$est['email']],
                  'region_id' =>  $estRegId,
                  'estate_code_id' => $estCodeId,
                  'street_name' =>  $est['street_name'],
                  'street_number' =>  $est['street_number'],
                  'estate_gh_post' =>  $est['estate_gh_post'],
                  'estate_address' =>  $est['estate_address'],
                  'plot_no' =>  $est['plot_no'],
                  'block_no' =>  $est['block_no'],
                  'house_no' =>  $est['house_no'],
                  'account_no' => $estAccNo,
                  'file_no' =>  $est['file_no'],
                  'account_status' =>  $est['account_status'],
                  'file_type_id' =>  $est['file_type_id'],
                  'buss_cert_no' =>  $est['buss_cert_no'],
                  'property_type_id' =>  $est['property_type_id'],
                  'property_use' =>  $est['property_use'],
                  'plot_size' =>  $est['plot_size'],
                  'property_class_id' =>  $est['property_class_id'],
                  'contract_type_id' =>  $est['contract_type_id'],
                  'commencement_date' =>  $est['commencement_date'],
                  'final_payment_date' =>  $est['final_payment_date'],
                  'keys_collect_date' =>  $est['keys_collect_date'],
                  'purchase_date' =>  $est['purchase_date'],
                  'purchase_price' =>  $est['purchase_price'],
                  'lease_period' =>  $est['lease_period'],
                  'unit_type' =>  $est['unit_type'],
                  'unit_no' =>  $est['unit_no'],
                  'apart_no' =>  $est['apart_no'],
                  'compound_no' =>  $est['compound_no'],
                  'room_no' =>  $est['room_no'],
                  'user_id' => $est['user_id'],
                  'lease_expiry_date' => $est['lease_expiry_date'],
                  'lease_renewal_date' => $est['lease_renewal_date'],
              ];
          } 
      }

      // dd($estatesToInsert);
     
      return $estatesToInsert;
}


function getUniquesEstateAccNos($estatesQueryRows): array {

  $estAccNos = [];

 // we get the unique estate when comparing with regcode eg. (ASH) and ecode (ATN)
 // and get the item with the maximum ID 
     foreach ($estatesQueryRows as $record) {
         $key = $record['rcode'] . '|' . $record['ecode']; 

        if (!isset($estAccNos[$key]) || $record['eid'] > $estAccNos[$key]['eid']) {
            $estAccNos[$key] = $record;
        }
    }


    return array_values($estAccNos);

  
}


function getIndex($data, $item){

    foreach ($data as $key => $value) {
        if($value['account_no'] === $item['account_no']) {

            $index = $key;
            return $index;
        }
    }
}


function getEstateDataWithAccNos(array $estates, array $uniqueEstateAccNos, array $estCodeRegs) : array {

    foreach ($estates as $key => $selEstate) {
          
           $data =  array_filter($uniqueEstateAccNos, function($item) use($selEstate){

    
              return $item['rcode'] === $selEstate['region_id'] && $item['ecode'] ===
                      $selEstate['estate_code_id'];
            });
      

    
     
      if(count($data) > 1) {

        $sort = sortItems($data, 'eid', 'DESC');
        $found = $sort[0];

        $estUIndex = getIndex($uniqueEstateAccNos, $found);

      } elseif(count($data) == 1) {

         $sort = sortItems($data, 'eid', 'DESC');
         $found = $sort[0];

           $estUIndex = getIndex($uniqueEstateAccNos, $found);
      } else {
        $found = null;
        $estUIndex = null;
      }
 
   

        $foundItem = $found;
    
        if($foundItem) {
            //if found we generate the new account number for the estate
            // and update the uniqueEstateAccNo to hold the latest
            // account no generated for that Reg->Estate for it to be used 
            // subsequent estate acc generation 

            
              $checkcode1 = 'SHC-'.$selEstate['region_id'].$selEstate['estate_code_id'];
              $checkcode2 = trim($foundItem['account_no'], $checkcode1);
              $checkcode0 = (int) $checkcode2 + 1;
              $region_code = $selEstate['region_id'];
              $estate_code = $selEstate['estate_code_id'];

              $accountNumber =  'SHC-' . $region_code . $estate_code . sprintf('%04d', $checkcode0);
             
              
              foreach ($uniqueEstateAccNos as $accIndex => $value) {
                 if($value['account_no'] === $foundItem['account_no']){
                    
                    $uniqueEstateAccNos[$accIndex]['account_no'] = $accountNumber;
                 

                 }
              }             
        
              // if($foundItem['account_no'] === 'SHC-GRADAN0001'){
              //   dd('found', $uniqueEstateAccNos);
              // }
              $batchToInsert[] = [
                'account_no' => $accountNumber,
                'ecid' => $foundItem['ecid'],
                'regid' => $foundItem['regid']
              ];

              
              
        } else {

             // if it does not exist then  the generated account will end with 00001 
            // we add it to the $uniqueEstateAccNos for to be used for subsequent estate acc generation 
            
            // code...
            $region_code = $selEstate['region_id'];
            $estate_code = $selEstate['estate_code_id'];

            $estateAccNo =  'SHC-' . $region_code . $estate_code . '0001';
            $accountNumber = $estateAccNo;

          
            $newEstData = getNewEstateData($selEstate, $estCodeRegs);
               
                $newEstateWithAccNo = [
                    'account_no' => $accountNumber,
                    'rcode' => $newEstData['rcode'] ?? null,
                    'ecid' => $newEstData['ecid'] ?? null,
                    'regid' => $newEstData['regid'] ?? null,
                    'ecode' => $newEstData['ecode'] ?? null,
                    'eid' => null
                ];

              array_push($uniqueEstateAccNos, $newEstateWithAccNo);

              //   if($accountNumber === 'SHC-GRADAN0001'){
              //   dd('new', $uniqueEstateAccNos);
              // }

             $batchToInsert[] = [
                'account_no' => $accountNumber,
                'ecid' => $newEstData['ecid'] ?? null,
                'regid' => $newEstData['regid'] ?? null
              ];


        }


        }

        return $batchToInsert;
}

function getPropClassId($propClasses, $selectedPropClass){

  $classId = null;

    foreach($propClasses as $class){
      if($class['name'] === $selectedPropClass){
            $classId = $class['id'];
            break;
      }
    }

    return $classId;
}

function getPropertyTypeId($propertyTypes, $selectedPropType){

  $propTypeId = null;

    foreach($propertyTypes as $ptype){
      if($ptype['name'] === $selectedPropType){
            $propTypeId = $ptype['id'];
            break;
      }
    }

    return $propTypeId;
}

function getContractTypeId($contractTypes, $selectedContractType){

  $contractTypeId = null;

    foreach($contractTypes as $ctype){
      if($ctype['name'] === $selectedContractType){
            $contractTypeId = $ctype['id'];
            break;
      }
    }

    return $contractTypeId;
}

function getFileTypeId($fileTypes, $selectedFileType){

  $fileTypeId = null;

    foreach($fileTypes as $file){
      if($file['name'] === $selectedFileType){
            $fileTypeId = $file['id'];
            break;
      }
    }

    return $fileTypeId;
}



function getNewEstateData($estate, $estCodeRegs) {


  $data = array_filter($estCodeRegs, function($item) use ($estate){

     return $item['rcode'] === $estate['region_id'] && $item['ecode'] === $estate['estate_code_id'];
  });

 
  return array_shift($data);

}

function regionCodeExists(string $selectedRegCode, array $regionCodes, FormValidator $validator, string $field){
  
    if(!in_array($selectedRegCode, $regionCodes)){
         $validator->addCustomError($field, "$field $selectedRegCode does not exist. Please check spelling or add to list of regions"); 
         return false;
    } else {
      return true;
    }
}

function estateCodeExists(string $selectedEstCode, array $estateCodes, FormValidator $validator, string $field){
    if(!in_array($selectedEstCode, $estateCodes)){
         $validator->addCustomError($field, "$field $selectedEstCode does not exist. Please check spelling or add to list of estate locations"); 
         return false;
    } else {
      return true;
    }
}

function lookupForEstateCode($regionCode, $estateCode, $regionEstateLookup, FormValidator $validator, string $field) {

    $valid = false;

    foreach($regionEstateLookup as $reg => $lookups) {
      
           if($reg === $regionCode && in_array($estateCode, $lookups)){
                $valid = true;
                break;
           } 
    }
    
    if($valid){
      return true;
    } else {
      $validator->addCustomError($field, "$field $estateCode is not compatible with Region_Code $regionCode."); 
      return false;
    }
}








    

