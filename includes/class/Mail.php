<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once '../../../vendor/autoload.php';

class Mail
{
    protected $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    protected function configure()
    {
        // SMTP::DEBUG_OFF is equal to 0
        // Enable verbose debug output is equal to 2
        // $this->mailer->SMTPDebug = 2;
        $this->mailer->SMTPDebug = SMTP::DEBUG_OFF;

        // Set mailer to use SMTP
        $this->mailer->isSMTP();
        // Specify main and backup SMTP servers
        $this->mailer->Host = "mail.electronicdiv.com";
        // Enable SMTP authentication
        $this->mailer->SMTPAuth = true;
        // SMTP username
        $this->mailer->Username = "shc@electronicdiv.com";
        //   GKC2wUmMY33t
        $this->mailer->Password = "vuOt).52H2]}";
        // Enable TLS encryption, `ssl` also accepted
        $this->mailer->SMTPSecure = 'ssl';
        // TCP port to connect to
        $this->mailer->Port = 465;
    }

    public function send(string $to, string $subject, string $body, array $attachments = [])
    {
        try {
            //Recipients
            $this->mailer->setFrom("shc@electronicdiv.com", $subject);
            $this->mailer->addAddress($to); // Add a recipient
            // Content
            $this->mailer->isHTML(true); // Set email format to HTML
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;

            // Attachments
            if(count($attachments) > 0) {
                
                foreach ($attachments as $key => $attachment) {
                    $this->mailer->addAttachment(path: $attachment['path'], name: $attachment['name'] ?? '');
                }

                $this->clearOldAttachments(filePrefix: 'bill');
            }

            $this->mailer->send();
            return true;
        } catch (Exception $e) {

            // return false;
            $msg = "Mailer Error: {$this->mailer->ErrorInfo}";
           
        }
    }

 
    public function clearOldAttachments(string $filePrefix, int $minutes = 30){
    
        $attachmentsFolder =   __DIR__ .'../../../media/attachments';

        $files = glob($attachmentsFolder . "/$filePrefix-*.pdf");

        $threshold = time() - ($minutes * 60);

        foreach ($files as $file) {
            if(filemtime($file) < $threshold) {
                unlink($file);
            }
        }
    }
}
