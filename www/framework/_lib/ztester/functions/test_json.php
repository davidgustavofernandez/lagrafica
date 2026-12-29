<?php

function https_amigo_json() 
{
	$url = 'https://comerciosproductosservicios.com/api/webservices.php?controller=sections_frequencies&action=listed&status=1&public_key=b1FCT2xaNXBGdEBxJWd8OGkobXBAT0d2TQ==&personal_key=a0c5YW1veUVSTWRzU3hLdFVBVmJwRXRNMg==';
	$a = file_get_contents($url);
	return $a;
}

header("Access-Control-Allow-Origin: *");
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Content-type: application/json; charset=utf-8');

echo https_amigo_json();
?>