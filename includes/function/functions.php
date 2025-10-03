<?php 
  define('DEFAULT_PLOT_SIZE', 0.25);
  define('RATE_MULTIPLIER', 4);
  define('OTP_EXPIRE_TIME_MINUTES', 5);
  define('SINGLE_BILL_PAYMENT', 'Single Bill Payment');
  define('PAYMENT_ON_ACCOUNT', 'Payment on Account');
  define('SUPER_ADMIN', '1*0#0*');
  define('STAFF', '5*3#2*');
  define('NONSTAFF', '1*0#0*');
  define('MEDIA_PATH', " __DIR__ .'../../../../../media/");
  define('PROPERTY_IMAGES', 'property-imgs');
  define('PROPERTY_DOCS', 'property-docs');
  define('STAFF_DOCS', 'staff-docs');
  define('SUCCESS', 'success');
  define('ONETIME', 'onetime');
  define('PENDING', 'pending');
  define('PENDING_OTP', 'pending otp');
  define('FAILED', 'failed');
  define('REFUNDED', 'refunded');
  define('APPROVED', 'approved');
  define('CANCELLED', 'cancelled');
  define('SELF', 'Self');
  define('OTHERS', 'Others');
  define('FINAL_PAYMENT', 'Final Payment');
  define('ADVANCE_PAYMENT', 'Advance Payment');
  define('FURTHER_PAYMENT', 'Further Payment');
  define('FULL_PAYMENT', 'Full Payment');
  define('PART_PAYMENT', 'Part Payment');
  define('CHEQUE', 'Cheque');
  define('CASH', 'Cash');
  define('MOMO', 'Momo');
  define('BANK_TRANSFER', 'Bank Transfer');
  define('SMS', 'SMS');
  define('EMAIL', 'E-mail');
  define('BOTH', 'Both E-mail and SMS');
  define('GRT', 'GRT');
  define('SHC', 'SHC');
  define('CREATE_ESTATE_SMS', 'Create Estate SMS');
  define('CREATE_ESTATE_EMAIL', 'Create Estate Email');
  define('PAYMENT_OTP_SMS', 'Payment OTP SMS');
  define('CHEQUE_PAYMENT', 'Cheque Payment - Final Payment SMS');
  define('CHEQUE_PAYMENT_CLEARS_SMS', 'Cheque Payment - Final Payment SMS after Cheque clears');
  define('OTHER_PAYMENT_SOURCE_SMS', 'Other Payment Source - Final Payment SMS');
  define('CREATE_MODAL_ERROR_ID', 'create-error');
  define('EDIT_MODAL_ERROR_ID', 'edit-error');
  define('GROUND_RENT', 'Ground Rent');
  define('GROUND_RENT_ARREARS', 'Ground Rent Arrears');
  define('APARTMENT', 'Apartment');
  define('FLAT', 'Flat');
  define('DETACHED_BUNGALOW', 'Detached Bungalow');
  define('SEMI_DETACHED_BUNGALOW', 'Semi-detached bungalow');
  define('COMPOUND', 'Compound');
  define('TERRACED', 'Terraced');
  define('BUNGALOW', 'Bungalow');
  define('EXPIRED', 'Expired');
  define('SUSPENDED', 'Suspended');
  define('ACTIVE', 'Active');
  define('INACTIVE', 'Inactive');
  define('USED', 'Used');
  define('INVALID', 'Invalid');
  define('SYS_ADMIN', 'System Admin');
  define('USER_AUDIT', 'UserAudit');
  define('SYSTEM_AUDIT', 'SystemAudit');
  define('NETWORK_AUDIT', 'NetworkAudit');
  define('TRANSACTION_AUDIT', 'TransactionAudit');
  define('WEB', 'Web');
  define('SINGLE_YEAR', 'Single Year');
  define('YEAR_RANGE', 'Year Range');
  define('CREATING', 'CREATING');
  define('UPDATING', 'UPDATING');
  define('NORMAL_BILL', 'Normal');
  define('FIXED_BILL', 'Fixed');
  define('CONSOLIDATED_PAYMENT', 'Consolidated Payment');
  define('PER_ANNUM', 'Per Annum');
  define('ONETIME_UOM', 'One time');
  define('RECURRING', 'Recurring');
  define('NON_RECURRING', 'Non Recurring');
  define('NUMBER_INPUT', 'number');
  define('TEXT_INPUT', 'text');
  define('EMAIL_INPUT', 'email');
  define('SELECT_INPUT', 'select');
  define('PHONE_INPUT', 'phone');
  define('IMAGE_INPUT', 'image');
  define('FILE_INPUT', 'file');
  define('TIME_FORMAT_24H', '24');
  define('ESTATES_CSV_TEMPLATE', 'estates_import.csv');
  define('SIGNATURE_IMAGES','signatures');

  const OWNER_TITLES = [
      'Mr',
      'Mrs',
      'Miss',
      'Dr',
      'Prof',
      'Rev',
      'Others'
  ];
  
function roundNo($amt){
	$amtConv = $amt;
	$fAmt = number_format($amtConv,0);
	echo $fAmt;
}

function filled(string $field) {
  
  return  isset($_POST[$field]) && !empty($_POST[$field]);
}

function roundOff($amt){
  $amtConv = $amt;
  $fAmt = number_format($amtConv,2);
  echo $fAmt;
}

function str_rplc($amt){
  $amtStr = $amt;
  $sAmt = str_replace(',', '', $amtStr);
  echo $sAmt;
}




/**
 * Check if user is system admin
 */
function systemAdmin() {
  return $_SESSION['role_name'] === SYSTEM_ADMIN;
}

/**
 * Check if user can use this permission
 */
function can(string $permission) {

  $roleAccessRights = $_SESSION['role_access_rights'];
  $userAccessRights = $_SESSION['user_access_rights'];
  
  if(systemAdmin()) {

    return true;

  } else if((in_array($permission, $roleAccessRights)) || in_array($permission, $userAccessRights)) {
    
    return true;

  } else {

    return false;
  }
}

/**
 * Check if user can not use this permission
 */

 function cannot(string $permission) {
      return !can($permission);
 }
 


/**
 * Check if user can have this menu
 */
function hasMenu(string $menu) {

  $menus = $_SESSION['merged_menus'];

  if(systemAdmin()) {

    return true;

  } else {

    return in_array($menu, $menus);
    
  }
}


/**
 * Check if user can have this parent menu
 */
function hasParentMenu(array $selectedMenus) {
  
  $menus = $_SESSION['merged_menus'];
 
  if(systemAdmin()) {
    return true;
  }
 
  $menuFound = false;
  
  foreach($selectedMenus as $menu) {
    if(in_array($menu, $menus)) {
      $menuFound = true;
      break;
    }
  }

  if($menuFound) {

    return true;

  }else {

    return false;
  }
}

function convertDateGMT($inputTime){
  // Set the input time in IST

  // Create a DateTime object with the IST time zone
  $istTimeZone = new DateTimeZone("Asia/Kolkata"); // IST Time Zone
  $datetime = new DateTime($inputTime, $istTimeZone);

  // Set the target timezone to GMT (UTC)
  $gmtTimeZone = new DateTimeZone("GMT");

  // Convert the time to GMT
  $datetime->setTimezone($gmtTimeZone);

  // Format and display the result

  if(getSetting('time_format') === TIME_FORMAT_24H) {

    echo $datetime->format('d-M-Y H:i:s'); 
  } else {
     echo $datetime->format('d-M-Y h:i a'); 
  }
}

function convertDateReg($dateinput){

  $originalDate = $dateinput;

  // Unix time = 1685491200
  $unixTime = strtotime($originalDate);

  // Pass the new date format as a string and the original date in Unix time
  $newDate = date("d-m-Y H:i:s", $unixTime);
  echo $newDate;

}

function formatDate($date, $format = 'Y-m-d') {
  return date($format, strtotime($date));
}



function numberConv($amt){
  $amtConv = $amt;
  $fAmt = number_format($amtConv,2);
  echo $fAmt;
}

function humanDate($theDate){
  $callDate = $theDate;
  $correctDate = date("l\, F jS\, Y", strtotime("$callDate"));
  echo $correctDate;

}

function onlyYear($theDate){
  $callYear = $theDate;
  $correctYear = date("Y", strtotime("$callYear"));
  echo $correctYear;
}

function dueYear($theDate){
  $callYr = $theDate;
  $correctYr = date("Y", strtotime("$callYr"));
  $dueYr = $correctYr + 1;
  echo $dueYr;
}
 
function humanTime($theTime){
  echo $theTime;

}

function isApiRequest(): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    return (
        stripos($accept, 'application/json') !== false ||
        stripos($contentType, 'application/json') !== false ||
        strtolower($requestedWith) === 'xmlhttprequest' ||
        !empty($auth)
    );
}



function getFileExtension(string $fileName) {
  $ext = pathinfo($fileName, PATHINFO_EXTENSION);
  return strtolower($ext);
}

function humanFileSize(int $size, $precision = 2) {
  $units = ['B' , 'KB', 'MB', 'GB', 'TB', 'PB'];
  $power = $size > 0 ? floor((log($size, 1024))) : 0;
  return number_format($size / pow(1024, $power), $precision, '.', ',') . ' ' . $units[$power];
}

function subtractAmt($a, $b){
  // the subtraction formular 
  $c = $a - $b;
  $cAmt = number_format($c,2);
  echo $cAmt;
}

// clean data
function inputValue(mixed $data){
  if(is_array($data)){
    $val = $data;
  }
  elseif($data === ''){
     $val = null;
  }else {
    $val = trim($data);
    $val = htmlspecialchars($val);
  }
  return $val;
}

/**
 * set old input values after validation
 * 
 */ 
function setOldInput($data) {
  $_SESSION['_old_input'] = $data;
}



/**
 * set old create input values after validation
 * 
 */ 
function setOldCreateModalInput($data) {
  $_SESSION['_old_create_modal_input'] = $data;
}


/**
 * set old update input values after validation
 * 
 */ 
function setOldUpdateModalInput($data) {
  $_SESSION['_old_update_modal_input'] = $data;
}


/**
 * check if value is in the session
 */

function sessionHas($field) {
  return isset($_SESSION[$field]);
}


/**
 * check if key and value is in the session
 */

function sessionKeyValuExists($key, $value) {
  
   return isset($_SESSION[$key]) && $_SESSION[$key] === $value;
 
}




function redirectBackWithErrors(array $errors) {
  // redirect back
  setOldInput($_POST);
  $_SESSION['errors'] = $errors;
  header ('location: '.$_SERVER['HTTP_REFERER']);
}
// set session data;
function setSessionData($key, $data) {
  $_SESSION[$key] = $data;
}

// get old input value
function old($key, $default = null)
{  

  // Check if key exists in the session
  if(isset($_SESSION['_old_input'][$key])) {
    return $_SESSION['_old_input'][$key];
  }

  // Check if key exists in the request data (POST)
  if(isset($_POST[$key])) {
    return $_POST[$key];
  }
  
  // Return the default value if the key is not found
  return $default;
 
}




/**
 * get old create modal input value
*/
function oldCreate($key, $default = null)
{  

  // Check if key exists in the session
  if(isset($_SESSION['_old_create_modal_input'])) {

    return $_SESSION['_old_create_modal_input'][$key];

  }

  return $default;

}


/**
 * get old update modal input value
*/
function oldUpdate($key, $default = null)
{  

  // Check if key exists in the session
  if(isset($_SESSION['_old_update_modal_input'])) {

    return $_SESSION['_old_update_modal_input'][$key];

  }

  return $default;

}

function sortItems(array $items, string $key, string $direction): array {
 
    if(strtoupper($direction) === 'ASC') {

        usort($items, function ($a, $b) use ($key) {
            return $a[$key] <=> $b[$key]; 
        });

    } else {
        
        usort($items, function ($a, $b) use ($key) {
            return $b[$key] <=> $a[$key];
        });

    }

    return $items;
}



function getSetting(string $settingKey) {

    $findSetting = null;
		foreach ($_SESSION['general_settings'] ?? [] as $key => $value) {
     
		if($value['setting_key'] === $settingKey) {
			$findSetting = $value;
			break;
		}
  
	}

   
    if(is_null($findSetting)) {
      throw new Exception('Can not find setting value with key: ' . $settingKey);
    } else {
      return $findSetting['setting_value'];
    }
}





function getFormattedNumber(
  $value, 
  $locale = 'en-GH', 
  $style = NumberFormatter::DECIMAL, 
  $precision = 2, 
  $groupingUsed = true, 
  $currencyCode = 'GHS'
  ) {
  
  $formatter = new NumberFormatter($locale, $style);
  $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision);
  $formatter->setAttribute(NumberFormatter::GROUPING_USED, $groupingUsed);

  if($style === NumberFormatter::CURRENCY) {
    $formatter->setTextAttribute(NumberFormatter::CURRENCY_CODE, $currencyCode);
  }

  return $formatter->format($value);
}


function generatePassword($length = 10) {
  $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+-=[]{}<>?';
  $password = '';

  for ($i = 0; $i < $length; $i++) {
      $randomIndex = random_int(0, strlen($characters) - 1);
      $password .= $characters[$randomIndex];
  }

  return $password;
}

// calculate bill amount

function calculateBillAmount($numOfYears, $rate, $plotSize) {
 
  if($plotSize > DEFAULT_PLOT_SIZE) {
    
    $billTotal = $rate * $plotSize * RATE_MULTIPLIER * $numOfYears;
  
  } else {
   
    $billTotal = $rate * DEFAULT_PLOT_SIZE * 1 * $numOfYears;
  }

  
  return $billTotal;

}



// display error
function error($field){
   if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
   
    foreach ($errors as $key => $error) {
        if ($key === $field) {
          echo "<p id='error' class='text-danger'>$error[0]</p>";
        }
    }
  } 
}

function generateBillYears() {
  $currentYear = date('Y');
  $startYear = $currentYear - 10;
  $endYear = $currentYear;
  for ($year = $startYear; $year <= $endYear; $year++) {
    echo "<option value='$year'>$year</option>";
  }
}

function generateBillYearRangeYears() {
  $currentYear = date('Y');
  $startYear = $currentYear - 30;
  $endYear = $currentYear;
  for ($year = $startYear; $year <= $endYear; $year++) {
    echo "<option value='$year'>$year</option>";
  }
}

function generateSlug($string, $delimiter = '-') {
  // Convert accented characters to their ASCII equivalents
  $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
  
  // Convert the string to lowercase
  $slug = strtolower($slug);
  
  // Replace any non-letter or digit characters with the delimiter
  $slug = preg_replace('/[^a-z0-9]+/i', $delimiter, $slug);
  
  // Trim any leading or trailing delimiters
  $slug = trim($slug, $delimiter);

  return $slug;
}

function createModalError(string $field){
   if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
   
    foreach ($errors as $key => $error) {
        if ($key === $field) {
          $id = CREATE_MODAL_ERROR_ID;
         if(sessionKeyValuExists('action', CREATING)){
          echo "<p id='$id' class='text-danger'>$error[0]</p>";
         } 
         
        }
    }
  } 
}


function editModalError(string $field){
   if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
   
    foreach ($errors as $key => $error) {
        if ($key === $field) {
          $id = EDIT_MODAL_ERROR_ID;
          if(sessionKeyValuExists('action', UPDATING)){
          echo "<p id='$id' class='text-danger'>$error[0]</p>";
          }
        }
    }
  } 
}


function isConsolidatedBill(array $bill): bool {
    
    return !is_null($bill['consolidated_batchid']);
}


function stackTrace() {
  $stack = debug_backtrace();
  $output = 'Stack trace:' . PHP_EOL;

  $stackLen = count($stack);
  for ($i = 1; $i < $stackLen; $i++) {
      $entry = $stack[$i];

      $func = $entry['function'] . '(';
      $argsLen = count($entry['args']);
      for ($j = 0; $j < $argsLen; $j++) {
          $func .= $entry['args'][$j];
          if ($j < $argsLen - 1) $func .= ', ';
      }
      $func .= ')';

      $output .= '#' . ($i - 1) . ' ' . $entry['file'] . ':' . $entry['line'] . ' - ' . $func . PHP_EOL;
  }

  return $output;
}

function generateBillCode($selectedBillCode, $year, $newSerial, $arrears = false) {

  if($selectedBillCode === GRT) {
   
      if($arrears) {

        $inv = 'INVA' . $selectedBillCode . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);

      } else {

        $inv = 'INVN' . $selectedBillCode . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);
      }

  } else {
       $inv = 'INVO' . $selectedBillCode . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);
  }

  return $inv;
}

function generateTransacID(int $id) {

 
    $year = (new DateTime())->format('Y');
    $month = (new DateTime())->format('m');
    $day = (new DateTime())->format('d');

    $id = $id + 1;

    $transID = SHC . $year . $month . $day . str_pad($id, 5, '0', STR_PAD_LEFT);  
    return $transID;
}

function replaceTemplatePlaceholders($tempData, $template){
 
  foreach ($tempData as $key => $value) {
      $template = str_replace('{' . $key . '}', $value, $template);
  }
  return $template;
  }

function dd(...$data){
  foreach ($data as $key => $value) {
    echo '<pre>';  print_r($value);  echo '</pre>';
  }
  exit();
}

function production() {
  return $_SERVER['SERVER_ADDR'] !== '127.0.0.1'; 
}

function development(){
  return ! production();
}


function notify(string $type, string $message) {
  $types = ['alert', 'danger', 'info'];

  if(!in_array($type, $types)) {
    throw new InvalidArgumentException('message type should be any of these: ', implode(', ', $types));
  }

  $_SESSION[$type] = $message;
};

function convertRole($role){
  if ($role == '1*0#0*') {
    # this is for the sys admin
    echo "System Administrator";
  }
  elseif ($role == '0*#33#') {
    # this is for the admin
    echo "Admin";
  }
  elseif ($role == '1*#86#') {
    # this is for the customer service support
    echo "Customer Service Support";
  }
  elseif ($role == '0*##1#') {
    # this is for the self-service
    echo "Self-Service";
  }
  elseif ($role == '0*#44#') {
    # this is for the back office
    echo "Back-Office";
  }
  elseif ($role == '0*#00#') {
    # this is for the staffs
    echo "Client";
  }
  
}

// user access rights

function userCan(): bool {
  return true;
}

// Media 
function hashCollectionName($collectionName) {
  return hash('sha256', $collectionName);
}



function getFileData(string $field): array
{
    
    $tmpName = $_FILES[$field]['tmp_name'];
                            
    return  [
        'name' => $_FILES[$field]['name'],
        'type' => $_FILES[$field]['type'],
        'tmp_name' => $tmpName,
        'error' => $_FILES[$field]['error'],
        'size' => $_FILES[$field]['size']
    ];
}



define('BASE_PATH', dirname(__DIR__)); // or realpath(__DIR__ . '/../')

function folder_path(string $relative = ''): string
{
    return rtrim(BASE_PATH . DIRECTORY_SEPARATOR . ltrim($relative, DIRECTORY_SEPARATOR), DIRECTORY_SEPARATOR);
}


function pdfConvertDateGMT($inputTime){
  // Set the input time in IST

  // Create a DateTime object with the IST time zone
  $istTimeZone = new DateTimeZone("Asia/Kolkata"); // IST Time Zone
  $datetime = new DateTime($inputTime, $istTimeZone);

  // Set the target timezone to GMT (UTC)
  $gmtTimeZone = new DateTimeZone("GMT");

  // Convert the time to GMT
  $datetime->setTimezone($gmtTimeZone);

  // Format and display the result

  if(getSetting('time_format') === TIME_FORMAT_24H) {

    echo $datetime->format('d/m/Y H:i:s'); 
  } else {
     echo $datetime->format('d/m/Y h:i a'); 
  }
}


function generateShortId($length = 12): string {
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $id = '';
    for ($i = 0; $i < $length; $i++) {
        $id .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $id;
}



function upload($file, $modelType, $modelId, $collectionName, $prefix = 'file_', $targetDir = MEDIA_PATH) {
       

  
  $uploadDir = $targetDir . $collectionName;

  if (!file_exists($uploadDir)) {
      mkdir($uploadDir, 0777, true);
  }
 
  $fileName = basename($file['name']);
  $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
  $newDocumentFileName = uniqid($prefix, true) . '.' . $fileExtension;
 
  $filePath = $uploadDir . '/' . $file['name'];
  $mimeType = $file['type'];
  $size = $file['size'];

  if (move_uploaded_file($file['tmp_name'], $filePath)) {
    
      $data = [
          'model_type' => $modelType,
          'model_id' => $modelId,
          'collection_name' => $collectionName,
          'file_name' => $file['name'],
          'mime_type' => $mimeType,
          'size' => $size,
      ];


      return $data;
  }

  throw new \Exception("File upload failed to $collectionName folder.");
}



function deleteFiles($mediaItems, $uploadDir = MEDIA_PATH) {
    try {
      foreach ($mediaItems as $mediaItem) {
        $filePath = $uploadDir . $mediaItem['collection_name'] . '/' . $mediaItem['file_name'];
        if (file_exists($filePath)) {
        
            unlink($filePath);
        }
    }
    } catch (\Exception $e) {
      print_r($e->getMessage());
    }
}

function deleteFile($mediaItem, $uploadDir = MEDIA_PATH) {
    try {
      
        $filePath = $uploadDir . $mediaItem['collection_name'] . '/' . $mediaItem['file_name'];
        if (file_exists($filePath)) {
        
            unlink($filePath);
        }
    
    } catch (\Exception $e) {
      print_r($e->getMessage());
    }
}
?>