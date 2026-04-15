<?php
require_once __DIR__ . '/../../vendor/autoload.php';

$server = new nusoap_server();

$server->configureWSDL('kalkulator_service', 'urn:kalkulator');

function kali($a, $b)
{
    return $a * $b;
}

function tambah($a, $b)
{
    return $a + $b;
}

function kurang($a, $b)
{
    return $a - $b;
}

function bagi($a, $b)
{
    if ($b == 0) {
        return new soap_fault('Client', '', 'Tidak bisa membagi dengan angka nol.');
    }
    return $a / $b;
}

$server->register('kali', 
    array('a' => 'xsd:int', 'b' => 'xsd:int'), 
    array('return' => 'xsd:int'), 
    'urn:kalkulator', 'urn:kalkulator#kali', 'rpc', 'encoded', 'Fungsi untuk mengalikan dua angka');

$server->register('tambah', 
    array('a' => 'xsd:int', 'b' => 'xsd:int'), 
    array('return' => 'xsd:int'), 
    'urn:kalkulator', 'urn:kalkulator#tambah', 'rpc', 'encoded', 'Fungsi untuk menjumlahkan dua angka');

$server->register('kurang', 
    array('a' => 'xsd:int', 'b' => 'xsd:int'), 
    array('return' => 'xsd:int'), 
    'urn:kalkulator', 'urn:kalkulator#kurang', 'rpc', 'encoded', 'Fungsi untuk mengurangkan dua angka');

$server->register('bagi', 
    array('a' => 'xsd:int', 'b' => 'xsd:int'), 
    array('return' => 'xsd:float'), 
    'urn:kalkulator', 'urn:kalkulator#bagi', 'rpc', 'encoded', 'Fungsi untuk membagi dua angka');

$server->service(file_get_contents("php://input"));
exit();