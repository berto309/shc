<?php

class SendEmailJob {
    

    public function __construct(protected string $email, protected string $subject, protected string $body)
    {}

    public function handle(): void
    {
        # code...
    }

}