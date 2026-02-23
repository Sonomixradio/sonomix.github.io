<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

echo file_get_contents("https://s2.servicioderadio.com/cp/get_info.php?p=8664");