<?php
// require_once('../../class/Mail.php');

class SendUserCrendentialsEmail {
    

    public function __construct(protected string $email, protected array $data)
    {}

    public function handle(): void
    {
       $mail = new Mail();

       $subject = 'SHC Portal';
       
       $newUser = $this->data['user'];
       $username = $this->data['username'];
       $password = $this->data['password'];

       $body = "Dear $newUser, your account has been successfully created with your credential to login into the system. Username: {$username} . Password: {$password} . Please change your password when you login.";
      
       $mail->send( to: $this->email, subject: $subject, body: $body);
    }

}