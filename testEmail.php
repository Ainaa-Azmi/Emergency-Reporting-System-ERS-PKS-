<?php
require __DIR__ . '/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function ersEmail($receiverMail, $subject, $body){
$phpMailer = new PHPMailer(true);
$phpMailer->SMTPDebug = SMTP::DEBUG_SERVER;
$phpMailer->isSMTP();
$phpMailer->Host = "smtp.zoho.com";
$phpMailer->SMTPAuth = true;
$phpMailer->Username = "ers.pks@jtmk.org";
$phpMailer->Password = "3m@ilERS.pks";
$phpMailer->SMTPSecure = "tls"; // or PHPMailer::ENCRYPTION_STARTTLS
$phpMailer->Port = 587;
$phpMailer->isHTML(true);
$phpMailer->CharSet = "UTF-8";
$phpMailer->setFrom("ers.pks@jtmk.org", "ERS PKS");

$phpMailer->addAddress("$receiverMail");
$phpMailer->Subject = "$subject";
$phpMailer->Body = "$body";
$phpMailer->send();
}
