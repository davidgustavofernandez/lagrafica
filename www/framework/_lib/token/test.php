<?php
require_once(dirname(__FILE__) . '/Class.Token.php');

$_token = new Token();
$_token->setChars(true, true, true, false);

$_token->setLength(20, 20);
$_string = $_token->getToken();

$_token->setLength(100, 100);
$_string1 = $_token->getToken();

$_token->setLength(100, 100);
$_string2 = $_token->getToken();

$_token->setLength(100, 100);
$_string3 = $_token->getToken();

$_token->setLength(100, 100);
$_string4 = $_token->getToken();

$_token->setLength(250, 250);
$_string5 = $_token->getToken();

$_token->setLength(2500, 2500);
$_string6 = $_token->getToken();

$_token->setLength(2500, 2500);
$_string7 = $_token->getToken();

$_token->setLength(1250, 1250);
$_string8 = $_token->getToken();

$_token->setChars(true, true, true, true);
$_token->setLength(25, 25);
$_string9 = $_token->getToken();

$_token->setChars(true, true, true, false);
$_token->setLength(50, 50);
$_string10 = $_token->getToken();

$_token->setLength(2500, 2500);
$_string11 = $_token->getToken();

$_token->setLength(25, 25);
$_string12 = $_token->getToken();

$_token->setChars(false, false, true, false);
$_token->setLength(30, 30);
$_string13 = $_token->getToken();

echo '20------------------------<br>' . $_string . '<br>';

echo '<br>100------------------------<br>' . $_string1 . '<br>';
echo '<br>100------------------------<br>' . $_string2 . '<br>';
echo '<br>100------------------------<br>' . $_string3 . '<br>';
echo '<br>100------------------------<br>' . $_string4 . '<br>';
echo '<br>250------------------------<br>' . $_string5 . '<br>';
echo '<br>2500------------------------<br>' . $_string6 . '<br>';
echo '<br>2500------------------------<br>' . $_string7 . '<br>';

// echo '<br>1250------------------------<br>' . $_string8 . '<br>';
echo '<br>25------------------------<br>' . $_string9 . '<br>';
echo '<br>50------------------------<br>' . $_string10 . '<br>';
echo '<br>Token ID x30--------------------<br>' . $_string13 . '<br>';

echo '<br>2500------------------------<br>' . $_string11 . '<br>';
echo '<br>25------------------------<br>' . $_string12 . '<br>';
