<?php

namespace App\Methods;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class Mailer
{
    private $mailer;

    public function __construct(MailerInterface $mailer)
    {
        $this->mailer = $mailer;
    }

    public function sendEmail($to, $subject, $template)
    {
        try {
            $email = (new TemplatedEmail())
                ->from(new Address('intranet@cecytechihuahua.edu.mx', 'Intranet Cecytech'))
                ->to($to)
                ->subject($subject)
                ->htmlTemplate($template);
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw  $e;
        }
    }

    public function sendEmailHtml($to, $subject, $template)
    {
        try {
            $email = (new Email())
                ->from(new Address('intranet@cecytechihuahua.edu.mx', 'Intranet Cecytech'))
                ->to($to)
                ->subject($subject)
                ->html($template);
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw  $e;
        }
    }

    public function sendTextEmail($to, $subject, $text)
    {
        try {
            $email = (new Email())
                ->from(new Address('intranet@cecytechihuahua.edu.mx', 'Intranet Cecytech'))
                ->to($to)
                ->subject($subject)
                ->text($text);
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw  $e;
        }
    }

    public function sendTextEmailToAdminToo($to, $subject, $text)
    {
        try {
            $email = (new Email())
                ->from(new Address('intranet@cecytechihuahua.edu.mx', 'Intranet Cecytech'))
                ->to($to)
                ->cc('davidrivecoro@gmail.com')
                ->subject($subject)
                ->text($text);
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw  $e;
        }
    }
}