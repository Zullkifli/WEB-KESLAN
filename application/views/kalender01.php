<?php
$jsonStrint = json_encode($datakalender);
header('Content-Type: application/json');
print_r($jsonStrint);
?>