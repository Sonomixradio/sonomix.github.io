<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

if (!isset($_GET['q'])) {
    exit;
}

$url = $_GET['q'];
echo file_get_contents($url);