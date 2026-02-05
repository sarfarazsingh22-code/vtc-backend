<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class EmailService
{
    private string $emailDir;

    public function __construct(ParameterBagInterface $params)
    {
        $this->emailDir = $params->get('kernel.project_dir') . '/var/emails';
        
        if (!is_dir($this->emailDir)) {
            mkdir($this->emailDir, 0777, true);
        }
    }

    public function sendConfirmationEmail(string $email, string $token): void
    {
        $confirmLink = "http://localhost:81/api/users/confirm?token=" . $token;
        
        $content = "To: {$email}\n";
        $content .= "Subject: Confirm your account\n";
        $content .= "Date: " . date('Y-m-d H:i:s') . "\n\n";
        $content .= "Please click the following link to confirm your account:\n\n";
        $content .= $confirmLink . "\n";

        $filename = $this->emailDir . '/' . date('Y-m-d_His') . '_' . md5($email) . '.txt';
        file_put_contents($filename, $content);
    }
}
