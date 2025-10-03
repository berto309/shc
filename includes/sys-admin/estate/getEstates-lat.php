<?php


  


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


foreach($estatesToInsert as $index => $selEstate) {
    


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
             
            
              $uniqueEstateAccNos[$estUIndex]['account_no'] = $accountNumber;

              
        
              $batchToInsert[] = [
                'account_no' => $accountNumber,
                'ecid' => $foundItem['ecid'],
                'regid' => $foundItem['regid']
              ];

        } else {

             // if it does not exist then  the generated account will end with 00001 
            // we add to the $uniqueEstateAccNos for to be used for subsequent estate acc generation 
            
            // code...
            $region_code = $selEstate['rcode'];
            $estate_code = $selEstate['ecode'];

            $estateAccNo =  'SHC-' . $region_code . $estate_code . '0001';
            $accountNumber = $estateAccNo;

                $newEstateWithAccNo = [
                    'account_no' => $accountNumber,
                    'rcode' => $selEstate['rcode'],
                    'ecid' => $foundItem['ecid'] ?? null,
                    'regid' => $foundItem['regid'] ?? null,
                    'ecode' => $selEstate['ecode'],
                    'eid' => $foundItem['eid'] ?? null
                ];

              array_push($uniqueEstateAccNos, $newEstateWithAccNo);

             $batchToInsert[] = [
                'account_no' => $accountNumber,
                'ecid' => $foundItem['ecid'] ?? null,
                'regid' => $foundItem['regid'] ?? null
              ];


        }


    
}


dd($batchToInsert);

