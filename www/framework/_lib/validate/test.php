<?php
require_once(dirname(__FILE__) . '/Class.Validate.php');

$data = array(
    'esp_price' => '+2000000',
    'esp_birthday' => '2020-08-03',
);

$post = Validate::factory($data)
    ->rules('esp_price', array('not_empty' => NULL, 'numeric' => NULL, 'max_length' => array(12), 'min_length' => array(7)))
    // ->rules('esp_price', array('not_empty' => NULL, 'decimal' => array(2, NULL), 'max_length' => array(12), 'min_length' => array(7)))
    ->rules('esp_birthday', array('not_empty' => NULL, 'min_length' => array(10), 'validateDate' => array('Y-m-d')));

if ($post->check()) {
    echo 'Bien';
} else {
    print_r($post->errors());
}
