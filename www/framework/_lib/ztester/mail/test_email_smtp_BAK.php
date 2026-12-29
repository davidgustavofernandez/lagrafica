<?php
require_once( dirname(__FILE__) . '/../../../_common/Class.Config.php');
$_c = new Configuration();
require_once( dirname(__FILE__) . '/../../handler/Class.Error.Handler.php');
$_e = new ErrorHandler();
require_once( dirname(__FILE__) . '/../../mails/Class.Sender.Smtp.php');

#-----------------------------------------------------------------------
# VARIABLES para el email
#-----------------------------------------------------------------------

$email_usuario = 'fernandezdg@gmail.com';
$email_nombre = 'David Fernandez';

$email_subject = 'Email de muestra';

#-----------------------------------------------------------------------
# GENERO CONTENIDO DEL EMAIL
#-----------------------------------------------------------------------
$elbody = file_get_contents('email_test_plantilla.html');

#-----------------------------------------------------------------------
# ENVIO EL EMAIL
#-----------------------------------------------------------------------
$sm = new SenderSmtp();
$sm->setPathMailHtml(PATH_MAIL_HTML);
$sm->setServer(SMTP_SERVER);
$sm->setDebug(SMTP_DEBUG);
$sm->setSecure(SMTP_SECURE);
$sm->setAuthentication(SMTP_AUTHENTICATION);
$sm->setPort(SMTP_PORT);
$sm->setUser(SMTP_USER);
$sm->setPassword(SMTP_PASS);
$sm->setEmailFromName('No Reply - Developersba');
$sm->setEmailFromEmail(FROM_EMAIL);
$sm->setEmailToName($email_nombre);
$sm->setEmailToEmail($email_usuario);
$sm->setEmailSubject($email_subject);
$sm->setEmailConten($elbody);
$sm->setSistem(CONFIG_SENDER_EMAIL);
$retorno = $sm->getSender();

if($retorno!='200') {
	$envio = "El email NO fue enviado.<br>Email Error: " . $retorno;
} else {
	$envio = "El email fue enviado con éxito";
}

#-----------------------------------------------------------------------
# SALIDA
#-----------------------------------------------------------------------
echo "<br>";
echo "Form Mail: " . FROM_EMAIL . "<br>";
echo "Estado del Envio : " . $envio . "<br>";
echo "Email destinatario : " . $email_usuario . "<br>";
echo "Nombre destinatario : " . $email_nombre . "<br>";
echo "Subject : " . $email_subject . "<br>";
echo "El HTML : " . "<br>";
echo $elbody . "<br>";

?>