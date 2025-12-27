<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class Mailer
{
    protected $ci;
    protected $mail;

    public function __construct()
    {
        $this->ci = &get_instance();
        $this->ci->load->config('mail');

        $config = $this->ci->config->item('mail');

        // $this->mail->SMTPDebug  = SMTP::DEBUG_SERVER;
        $this->mail             = new PHPMailer(true);
        $this->mail->isSMTP();
        $this->mail->Host       = $config['host'];
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = $config['username'];
        $this->mail->Password   = $config['password'];
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port       = $config['port'];
        $this->mail->isHTML(true);

        $this->mail->setFrom($config['from'], $config['fromName']);
    }

    public function send($to, $subject, $body)
    {
        try {
            $this->mail->addAddress($to);
            $this->mail->Subject    = $subject;
            $this->mail->Body       = $body;
            return $this->mail->send();
        } catch (Exception $e) {
            log_message('error', $this->mail->ErrorInfo);
            return false;
        }
    }
}
