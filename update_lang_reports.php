<?php
$en_file = "lang/en.json";
$km_file = "lang/km.json";

$en_data = file_exists($en_file) ? json_decode(file_get_contents($en_file), true) : [];
$km_data = file_exists($km_file) ? json_decode(file_get_contents($km_file), true) : [];

$en_data["Office / Department"] = "Office / Department";
$km_data["Office / Department"] = "ការិយាល័យ / ផ្នែក";

file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($km_file, json_encode($km_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "JSON language files updated successfully!";
