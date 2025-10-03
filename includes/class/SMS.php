<?php
class SMS
{
    protected string $key;
    protected string $sender_id;
    protected string $url;
    
    public function __construct()
    {
        $this->key = "secret key";       
    }
  
    public function sendSMS(string $phone, string $message, string $title = 'SHC')
    { 
        try {
            $msg = urldecode($message);

            $this->url = "https://apps.mnotify.net/smsapi?key=$this->key&to=$phone&msg=$msg&sender_id=$title";
    
            $response = file_get_contents($this->url);
        } catch (\Exception $e) {
            $_SESSION['danger'] = "Error => " . $e->getMessage();
            header ('location: '.$_SERVER['HTTP_REFERER']);
        }

    }
  
    public function sendBulkSMS(array $contacts, string $message, string $title = 'SHC')
    {
        $msg = urldecode($message);

        try {
            
            $msg = urldecode($message);

           foreach ($contacts as $phone) {

            $this->url = "https://apps.mnotify.net/smsapi?key=$this->key&to=$phone&msg=$msg&sender_id=$title";
    
            $response = file_get_contents($this->url);

           }
        } catch (\Exception $e) {
            $_SESSION['danger'] = "Error => " . $e->getMessage();
            header ('location: '.$_SERVER['HTTP_REFERER']);
        }

    }
}