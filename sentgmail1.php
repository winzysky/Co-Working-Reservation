<?php

$draft =   "<div style='margin-left: 2%; font-size: 20px;'>Dear {$name}</div>
<div style='margin-left: 2%; margin-top: 2%;'>We already booking your Seat on Table {$table} ({$amount} people) at {$Time_in} - {$Time_out} on {$selectdate}. </div>
<div style='margin-left: 2%;'>please verify your reservation again by scan QR code in front of the door before enter CO-working</div>
<div style='margin-left: 2%; margin-top: 2%; font-size: 20px;'>Thank you for your assistance</div>
";
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//required files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

//Create an instance; passing `true` enables exceptions
if (isset($_POST["send"])) {

$mail = new PHPMailer(true);

//Server settings
$mail->isSMTP();                              //Send using SMTP
$mail->Host       = 'smtp.gmail.com';       //Set the SMTP server to send through
$mail->SMTPAuth   = true;             //Enable SMTP authentication
$mail->Username   = 'win0983039874@gmail.com';   //SMTP write your email
$mail->Password   = 'kxfdgqpyezvgntpm';      //SMTP password
$mail->SMTPSecure = 'ssl';            //Enable implicit SSL encryption
$mail->Port       = 465;                                    

//Recipients
$mail->setFrom('win0983039874@gmail.com', 'KMITL STAFF'); // Sender Email and name
$mail->addAddress($name);     //Add a recipient email  
// $mail->addReplyTo('win0983039874@gmail.com', 'ben'); // reply to sender email

//Content
$mail->isHTML(true);               //Set email format to HTML
$mail->Subject = "Co-working Reservation";   // email subject headings
$mail->Body    = $draft;

// Success sent message alert
$mail->send();
// echo
// " 
// <script> 
// alert('Message was sent successfully!');
// </script>
// ";
}
?>