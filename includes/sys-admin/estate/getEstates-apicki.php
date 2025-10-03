<?php

// join regs/est_codes table
$estCodeRegs =  [
    [ 
    'rcode'=> 'GRA', 
    'ecid' => 4, 
    'regid' => 1, 
    'ecode' => 'DAN', 
    ]
];


$estatesQueryRows = [
  [
    'account_no' => 'SHC-ASHATN0002', 
    'rcode'=> 'ASH', 
    'ecid' => 2, 
    'regid' => 2, 
    'ecode' => 'ATN', 
    'eid' => 3
  ],
   [
    'account_no' => 'SHC-ASHATN0001', 
    'rcode'=> 'ASH', 
    'ecid' => 2, 
    'regid' => 2, 
    'ecode' => 'ATN', 
    'eid' => 2
  ],
   [
    'account_no' => 'SHC-GRAADN0001', 
    'rcode'=> 'GRA', 
    'ecid' => 1, 
    'regid' => 1, 
    'ecode' => 'ADN', 
    'eid' => 1
  ],

];

$estatesToInsert = [
   [
    'rcode'=> 'ASH', 
    'ecode' => 'ATN', 
   ],
   [
    'rcode'=> 'ASH', 
    'ecode' => 'ATN', 
  ],
  [
    'rcode'=> 'GRA', 
    'ecode' => 'ADN', 
  ],
  [
    'rcode'=> 'GRA', 
    'ecode' => 'DAN', 
  ],
];

function getUniquesEstateAccNos($estatesQueryRows): array {

  $estAccNos = [];

 // we get the unique estate when comparing with regcode (ASH) and ecode (ATN)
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


$batchToInsert = [];

$uniqueEstateAccNos = getUniquesEstateAccNos($estatesQueryRows);


foreach($estatesToInsert as $esIndex => $selEstate) {
    


     $data =  array_filter($uniqueEstateAccNos, function($item) use($selEstate){

    
        return $item['rcode'] === $selEstate['rcode'] && $item['ecode'] ===
                 $selEstate['ecode'];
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
 
      
    //   dd($found, $estUIndex);
      

        $foundItem = $found;
    
        if($foundItem) {
            //if found we generate the new account number for the estate
            // and update the uniqueEstateAccNo to hold the latest
            // account no generated for that Reg->Estate for it to be used 
            // subsequent estate acc generation 

            
              $checkcode1 = 'SHC-'.$selEstate['rcode'].$selEstate['ecode'];
              $checkcode2 = trim($foundItem['account_no'], $checkcode1);
              $checkcode0 = (int) $checkcode2 + 1;
              $region_code = $selEstate['rcode'];
              $estate_code = $selEstate['ecode'];

              $accountNumber =  'SHC-' . $region_code . $estate_code . sprintf('%04d', $checkcode0);
             
              
              foreach ($uniqueEstateAccNos as $accIndex => $value) {
                 if($value['account_no'] === $foundItem['account_no']){
                    
                    $uniqueEstateAccNos[$accIndex]['account_no'] = $accountNumber;
                 

                 }
              }

             

              
        
              $batchToInsert[] = [
                'account_no' => $accountNumber,
                'ecid' => $foundItem['ecid'],
                'regid' => $foundItem['regid']
              ];
              
          } else {

             // if it does not exist then  the generated account will end with 00001 
            // we add it to the $uniqueEstateAccNos for to be used for subsequent estate acc generation 
            
            // code...
            $region_code = $selEstate['rcode'];
            $estate_code = $selEstate['ecode'];

            $estateAccNo =  'SHC-' . $region_code . $estate_code . '0001';
            $accountNumber = $estateAccNo;

            $newEstData = getNewEstateData($selEstate, $estCodeRegs);
                
                $newEstateWithAccNo = [
                    'account_no' => $accountNumber,
                    'rcode' => $newEstData['rcode'],
                    'ecid' => $newEstData['ecid'],
                    'regid' => $newEstData['regid'],
                    'ecode' => $newEstData['ecode'],
                    'eid' => null
                ];

              array_push($uniqueEstateAccNos, $newEstateWithAccNo);

             $batchToInsert[] = [
                'account_no' => $accountNumber,
                'ecid' => $newEstData['ecid'],
                'regid' => $newEstData['regid'],
              ];


        }


    
}

function getNewEstateData($estate, $estCodeRegs) {

  $data = array_filter($estCodeRegs, function($item) use ($estate){
     return $item['rcode'] === $estate['rcode'] && $item['ecode'] === $estate['ecode'];
  });

  return $data[0];

}


dd($batchToInsert);

