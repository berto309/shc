<?php
require_once '../../includes/class/Builder.php';


try {
    
    $queryBuilder = new Builder($db);
 
    // get file types
    $fileTypes = $queryBuilder->table('file_types')->select(['id', 'name'])->get();
    // get property types
    $propertyTypes = $queryBuilder->table('property_types')->select(['id', 'name'])->get();
    // get property categories
    $propertyCategories = $queryBuilder->table('property_categories')->select(['id', 'name'])->get();
    // get property classes
    $propertyClasses = $queryBuilder->table('property_classes')->select(['id', 'name', 'rate'])->get();
    // get contract types
    $contractTypes = $queryBuilder->table('contract_types')->select(['id', 'name'])->get();
    // get estate codes
    $estateCodes = $queryBuilder->table('estate_codes')->select(['id', 'name', 'code'])->get();
    // get unit types
    $unitTypes = $queryBuilder->table('property_categories')->select(['id', 'name', 'code'])->get();
    // get property use
    $propertyUses = $queryBuilder->table('property_uses')->select(['id', 'name', 'code'])->get();
    // get owner titles
     $ownerTitles  = OWNER_TITLES;

  

} catch (\PDOException  $e) {
 if ($e->getCode() == '23000') {
     // Handle unique constraint violation
     echo "Duplicate entry. Please enter unique values.";
 } else {
     // Handle other PDO exceptions
     echo "Error: " . $e->getMessage();
 }
}