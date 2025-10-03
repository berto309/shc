<?php 

class CSVReader
{
    protected array $fileColumns = [];
    protected mixed $handle;

    public function __construct(
        protected string $file, 
        protected int $chunkSize = 1000, 
        protected string $delimiter = ',',
        ){
    
            $this->handle = fopen($this->file, 'r');
            $this->fileColumns = fgetcsv($this->handle);
        }

    public function readCsvRows()
    {

        $data = [];
        $i = 0;
        
       
        while (($row = fgetcsv($this->handle, $this->chunkSize, $this->delimiter)) !== false)
        {
             if (trim($row[0] ?? '') === '') {
                continue;
            }

            
            $isMultipleOfChunkSize = false;
            
          
             $data[] = $row;
            
            $i++;
           
           
            if($i != 0 && $i % $this->chunkSize == 0){
               
                $isMultipleOfChunkSize = true;
                $chunk = $data;
                $data = [];
                yield $chunk;
            } 
        
            

        }

        fclose($this->handle);
        
        if(!$isMultipleOfChunkSize){

            
            
            yield $data;
           

        }

        return;
    }

    public function getColumnHeaders(): array
    {
        return $this->fileColumns;
    }

    public function getHandledFile()
    {
        return $this->handle;
    }


}