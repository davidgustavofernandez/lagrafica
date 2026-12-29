<?php
require_once( dirname(__FILE__) . '/../../../_common/Class.Config.php');
$_c = new Configuration();
require_once( dirname(__FILE__) . '/../../handler/Class.Error.Handler.php');
$_e = new ErrorHandler();

#-----------------------------------------------------------------------
# VARIABLES para el email
#-----------------------------------------------------------------------
$email_usuario = 'fernandezdg@gmail.com';
$email_nombre = 'David Fernandez';
$email_subject = 'Email de muestra';

$email_title = 'email de muestra';
$email_url_to = 'apsiadis.com.ar';
$email_detail = 'detalle de muestra';

#-----------------------------------------------------------------------
# GENERO CONTENIDO DEL EMAIL
#-----------------------------------------------------------------------
$elbody = file_get_contents('email_test_plantilla.html');
$elbody = str_replace('[[[brand]]]',CONFIG_NAME_SITE,$elbody);
$elbody = str_replace('[[[title]]]',$email_title,$elbody);
$elbody = str_replace('[[[date]]]',CONFIG_DATE,$elbody);
$elbody = str_replace('[[[urlsite]]]',$email_url_to,$elbody);
$elbody = str_replace('[[[detail]]]',$email_detail,$elbody);

require_once( dirname(__FILE__) . '/PHPMailer_5_2_stable/PHPMailerAutoload.php');

$mail = new PHPMailer;

//$mail->SMTPDebug = 3;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = SMTP_SERVER;  // Specify main and backup SMTP servers
$mail->SMTPAuth = SMTP_AUTHENTICATION;                               // Enable SMTP authentication
$mail->Username = SMTP_USER;                 // SMTP username
$mail->Password = SMTP_PASS;                           // SMTP password
$mail->SMTPSecure = SMTP_SECURE;                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = SMTP_PORT;                                    // TCP port to connect to

$mail->setFrom(FROM_EMAIL, FROM_NAME);
$mail->addAddress($email_usuario, $email_nombre);     // Add a recipient
// $mail->addAddress('ellen@example.com');               // Name is optional
// $mail->addReplyTo('info@example.com', 'Information');
// $mail->addCC('cc@example.com');
// $mail->addBCC('bcc@example.com');

// $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = $email_subject;
$mail->Body    = $elbody;
// $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
}

?>