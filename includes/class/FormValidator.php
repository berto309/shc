<?php
class FormValidator
{
    protected $servername = "";
    protected $username = "";
    protected $password = "";
    protected $dbname = "";
    protected $data;
    protected $rules;
    protected $messages = [];
    protected $customAttributes = [];
    protected $errors = [];
    protected $validatedData = [];

    public function __construct($data, $rules, $messages = [], $customAttributes = [])
    {
        // db configs
        $this->servername = "localhost";
        $this->username =  $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret user" : "root";
        $this->password = $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "" : "";
        $this->dbname =  $_SERVER['SERVER_ADDR'] !== '127.0.0.1' ? "secret db" : "shc";

        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
        $this->customAttributes = $customAttributes;
    }

    
   
   
    public function validate()
    {   
            foreach ($this->rules as $field => $rule) {
                // Check for wildcard rule using '*'
                if (strpos($field, '.*') !== false) {
                    $baseField = strstr($field, '.*', true); // Get the base field name
                    $subField = str_replace($baseField . '.*.', '', $field);

                    $nestedArray = $this->getNestedValue($this->data, $baseField);

                    if (is_array($nestedArray)) {
                        foreach ($nestedArray as $index => $nestedItem) {
                            $nestedField = $baseField . '.' . $index . ($subField ? '.' . $subField : '');
                            $value = $this->getNestedValue($this->data, $nestedField);

                            $this->applyRules($nestedField, $value, $rule);
                        }
                    }
                } else {
                    $value = $this->getNestedValue($this->data, $field);
                    $this->applyRules($field, $value, $rule);
                }
            }

            return empty($this->errors);
    }

    protected function applyRules($field, $value, $rules)
    {
        $ruleArray = explode('|', $rules);

        foreach ($ruleArray as $singleRule) {
            $parts = explode(':', $singleRule);
            $ruleName = $parts[0];
            $parameters = isset($parts[1]) ? explode(',', $parts[1]) : [];

            if (!$this->validateRule($ruleName, $field, $parameters, $value)) {
                $this->addError($field, $ruleName, $parameters);
            }
        }
    }

    

    protected function validateRule($ruleName, $field, $parameters, $value)
    { 
        switch ($ruleName) {
            case 'required':
                return isset($value) && !empty($value);
            case 'required_if':
                return $this->validateRequiredIf($field, $value, $parameters);
            case 'string':
                return $this->validateString($value);
            case 'array':
                return $this->validateArray($value);
            case 'min':
                return isset($value) && strlen($value) >= $parameters[0];
            case 'max':
                return isset($value) && strlen($value) <= $parameters[0];
            case 'email':
                return isset($value) && filter_var($value, FILTER_VALIDATE_EMAIL);
            case 'current_password':  
                return $this->validateCurrentPassword($value, $parameters); 
                case 'file':
                    return $this->validateFile($field, $value, $parameters);
                case 'image':
                    return $this->validateImage($field, $value, $parameters);
                case 'mimes':
                    return $this->validateMimes($field, $value, $parameters);
                case 'dimensions':
                    return $this->validateDimensions($field, $value, $parameters);
                case 'maxSize':
                    return $this->validateMaxSize($field, $value, $parameters);
                case 'date':
                    return $this->validateDate($field, $value, $parameters);
                case 'date_format':
                    return $this->validateDateFormat($field, $value, $parameters);
                case 'unique':
                    return $this->validateUnique($field, $parameters[0], $parameters[1]);
            // Add more cases for other validation rules
            default:
                return true; // Return true for unsupported rules
        }
    }

    protected function getNestedValue($data, $key)
    {
        $keys = explode('.', $key);

        foreach ($keys as $part) {
            if (is_array($data) && array_key_exists($part, $data)) {
                $data = $data[$part];
            } else {
                return null; // Key not found
            }
        }

        return $data;
    }

    public function getCustomAttribute($field): string
    {
        if (strpos($field, '.') !== false) {
           
          return  preg_replace("/\d+/", '*' , $field);
        } else {
            return $field;
        }
    }


    protected function addError($field, $ruleName, $parameters = null)
    {
        $customMessage = $this->messages[$field][$ruleName] ?? null;
        $attribute = $this->customAttributes[$this->getCustomAttribute($field)] ?? $field;
        
    
        switch ($ruleName) {
            case 'required':
                $message = $customMessage ?? "The $attribute field is required.";
                break;
            case 'required_if':
                $compareColumn = $parameters[0] ?? $this->customAttributes[$this->getCustomAttribute($parameters[0])];
                $compareValue = $parameters[1];
                $message = $customMessage ?? "The $attribute field is required if $compareColumn is $compareValue.";
                break;
            case 'min':
                $message = $customMessage ?? "The $attribute must be at least {$parameters[0]} characters.";
                break;
            case 'max':
                $message = $customMessage ?? "The $attribute must be a maximum of {$parameters[0]} characters.";
                break;
            case 'email':
                $message = $customMessage ?? "The $attribute must be a valid email address.";
                break;
            case 'current_password':
                $message = $customMessage ?? "The $attribute does not match your current password";
                break;
            case 'file':
                $message = $customMessage ?? "The $attribute must be a file";
                break;
            case 'image':
                $message = $customMessage ?? "The $attribute must be a image";
                break;
            case 'mimes':
                $message = $customMessage ?? "The $attribute must be a a type of " . explode(', ', $parameters);
                break;
            case 'maxSize':
                $message = $customMessage ?? "The $attribute may not be greater than $parameters[0] kilobytres";
            case 'date':
                $message = $customMessage ?? "The $attribute is not a valid date";
                break;
            case 'date_format':
                $message = $customMessage ?? "The $attribute does not match the format " . join(',', $parameters);
                break;
            case 'dimensions':
                $message = $customMessage ?? "The $attribute  has invalid image dimensions";
                break;
            case 'unique':
                $message = $customMessage ?? "The $attribute  has already been taken.";
                break;
            case 'age_range':
                $message = $customMessage ?? "The $attribute  is not within this trip age range. Check the summary above";
                break;
            // Add more cases for other validation rules
            default:
                $message = $customMessage ?? "The $attribute has an invalid value.";
                break;
        }

        $this->errors[$field][] = $message;
    }


    public function getErrors()
    {
        return $this->errors;
    }

    public function addCustomError(string $field, string $message) {

        $this->errors[$field][] = $message;
    }

    public function getValidatedData()
    {
        return $this->data;
    }

    public function validateAndGetData()
    {     
        if ($this->validate()) {
            $this->validatedData = $this->data;
            return true;
        }

        return false;
    }

    protected function checkUnique($field, $tableName, $id = null)
    {
        
        // Create connection
        $conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare SQL statement
        $sql = "SELECT * FROM $tableName WHERE $field = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $this->data[$field]);

        // Execute statement
        $stmt->execute();

        // Get result
        $result = $stmt->get_result();

        // If ID is provided, exclude it from the check
        if ($id !== null) {
            while ($row = $result->fetch_assoc()) {
                if ($row['id'] == $id) {
                    continue;
                }
                return false; // Not unique
            }
            return true; // Unique
        }

        // If no ID is provided, check for uniqueness without excluding any record
        return $result->num_rows === 0;
    }

    protected function validateFile($field, $value, $ruleValue)
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            $this->addError($field, 'file');
        }
    }

    protected function validateMaxSize($field, $value, $ruleValue)
    {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $maxSize = (int)$ruleValue * 1024; // Kilobytes to bytes
            if ($_FILES[$field]['size'] > $maxSize) {
                $this->addError($field, 'maxSize');
            }
        }
    }

    protected function validateRequiredIf($field, $value, $parameters) {
        $compareColumn = $parameters[0];
        $compareValue = $parameters[1];

        $condition = $this->data[$compareColumn] === $compareValue;

        if($condition){
            return false;
        } else {
            return true;
        }

    }

    protected function validateCurrentPassword($value, $parameters)
    {
        
        // Create connection
        $conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare SQL statement
        $tableName = 'users';
        $sql = "SELECT password FROM $tableName WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $parameters[0]);
 
        // Execute statement
        $stmt->execute();

        // Get result
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
         
        return password_verify($value, $user['password']);
    }

    protected function validateDimensions($field, $value, $ruleValue)
    {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            [$maxWidth, $maxHeight] = explode(',', $ruleValue);
            [$width, $height] = getimagesize($_FILES[$field]['tmp_name']);

            if ($width > $maxWidth || $height > $maxHeight) {
                $this->addError($field, 'dimensions');
            }
        }
    }

    protected function validateImage($field, $value, $ruleValue)
    {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $fileMime = mime_content_type($_FILES[$field]['tmp_name']);
            $allowedImageMimes = ['image/jpeg', 'image/png', 'image/gif'];

            if (!in_array($fileMime, $allowedImageMimes)) {
                $this->addError($field, 'image');
            }
        }
    }


    protected function validateDate($attribute, $value, $param)
    {
        return (bool) strtotime($value);
    }

      protected function validateDateFormat($attribute, $value, $param)
    {  
        $formats = $param;
        $valid = false;
        foreach ($formats as $format) {
            
            $date = DateTime::createFromFormat($format, $value);
            
            if ($date && $date->format($format) === $value) {
                $valid = true;
                break;
            }
        }

       return $valid;
        
    }

    protected function validateDateEquals($attribute, $value, $param)
    {
        if (strtotime($value) !== strtotime($param)) {
            $this->addError($attribute, 'dateEquals', $param);
        }
    }

    protected function validateString($value): bool
    {
        return is_string($value);
        
    }

    protected function validateUnique($field, $tableName, $id = null)
    {
        
        // Create connection
        $conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
       
        // Prepare SQL statement
        $sql = "SELECT * FROM $tableName WHERE $field = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $this->data[$field]);
        
        // Execute statement
        $stmt->execute();

        // Get result
        $result = $stmt->get_result();
                // dd($result, $sql);
       
        // If ID is provided, exclude it from the check
        if ($id !== null) {
            while ($row = $result->fetch_assoc()) {
                
                if ($row['id'] == $id) {
                    continue;
                }
                return false; // Not unique
            }
            return true; // Unique
        }

        // If no ID is provided, check for uniqueness without excluding any record

        return $result->num_rows === 0;
    }

    protected function validateArray($value): bool
    {
        
        return is_array($value);
    }

  

    protected function validateMimes($field, $value, $ruleValue)
    {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $allowedMimes = explode(',', $ruleValue);
            $fileMime = mime_content_type($_FILES[$field]['tmp_name']);

            if (!in_array($fileMime, $allowedMimes)) {
                $this->addError($field, 'mimes');
            }
        }
    }

    protected function validateAfter($attribute, $value, $param)
    {
        if (strtotime($value) <= strtotime($param)) {
            $this->addError($attribute, 'after', $param);
        }
    }

    protected function validateAfterOrEqual($attribute, $value, $param)
    {
        if (strtotime($value) < strtotime($param)) {
            $this->addError($attribute, 'afterOrEqual', $param);
        }
    }

    protected function validateBefore($attribute, $value, $param)
    {
        if (strtotime($value) >= strtotime($param)) {
            $this->addError($attribute, 'before', $param);
        }
    }

    protected function validateBeforeOrEqual($attribute, $value, $param)
    {
        if (strtotime($value) > strtotime($param)) {
            $this->addError($attribute, 'beforeOrEqual', $param);
        }
    }

}



?>
