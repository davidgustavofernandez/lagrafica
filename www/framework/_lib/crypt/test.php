<?php
require_once(dirname(__FILE__) . '/../../_common/Class.Config.php');
$c = new Configuration();
require_once(dirname(__FILE__) . '/../../_lib/crypt/Class.Crypt.php');

##### Crypt
$dato = 'invitado_1357';
$_crypter = new Crypt();
$_crypter->setKey(CRYPT_VAR_USERS);
$onCrypter = $_crypter->getEncrypt($dato);
echo 'Dato encriptado:<br>';
echo $onCrypter . '<br><br>';

##### Decript
$dato = '44223031290936283e3540045b61';
$_crypter = new Crypt();
$_crypter->setKey(CRYPT_VAR_USERS);
$offCrypter = $_crypter->getDecrypt($dato);
echo 'Dato desencriptado:<br>';
echo $offCrypter;

echo '<br><br><br><br>';

$claves = array(
    'ALICIA1948',
    'ALDO44',
    'PAULAHOF8'
);

foreach ($claves as $clave) {
    $_crypter = new Crypt();
    $_crypter->setKey(CRYPT_VAR_USERS);
    $onCrypter = $_crypter->getEncrypt($clave);
    echo $onCrypter . '<br>';
}
