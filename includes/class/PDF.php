<?php



class PDF {

    /**
     * Generate pdf file and return the file location
     */
    public static function generate(string $template, string $file, array $data = [] ): string
    {
      

        $basePath = realpath(__DIR__ . '/../../');
        $attachmentsFolder = $basePath . '/media/attachments';
       
        if(file_exists($attachmentsFolder)) {
            
        } else {
             mkdir($attachmentsFolder, 0755, true); // Create attachment folder if file does not exist
        }

        

        
        try {
            ob_start();
    
            $pagesPath =  '../../../media/';
    
            
            $templatePath = $pagesPath .= $template;
              include $templatePath;
        
            $html = ob_get_clean();

            $pdf = new \Dompdf\Dompdf();
            $pdf->loadHtml($html);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $output = $pdf->output();
            $destPath = $attachmentsFolder . "/$file";
             
            file_put_contents($destPath, $output);
            
             return $destPath;

            } catch (\Exception $e) {
                dd('Something went wrong. error: '. $e->getMessage());
            }

      

    }
   
  
}