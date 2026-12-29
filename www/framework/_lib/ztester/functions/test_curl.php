<?php
require_once('Class.Use.Curl.php');

$url = 'https://comerciosproductosservicios.com/api/webservices.php';
$useCurl = new UseCurl();
$useCurl->setUrl($url);
$useCurl->setPostString("controller=sections_frequencies&action=listed&status=1&public_key=b1FCT2xaNXBGdEBxJWd8OGkobXBAT0d2TQ==&personal_key=a0c5YW1veUVSTWRzU3hLdFVBVmJwRXRNMg==");
$useCurlRetorno = $useCurl->do_request();

echo '<strong>Retorno por CURL: '.$url.'</strong>';
echo '<br>';
print_r($useCurlRetorno);
echo '<br>';

?>