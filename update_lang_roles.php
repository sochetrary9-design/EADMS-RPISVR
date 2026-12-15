<?php
$en_file = "lang/en.json";
$km_file = "lang/km.json";

$en_data = file_exists($en_file) ? json_decode(file_get_contents($en_file), true) : [];
$km_data = file_exists($km_file) ? json_decode(file_get_contents($km_file), true) : [];

$new_en = [
    "លោកគ្រូ-អ្នកគ្រូ" => "Teacher / Staff",
    "ប្រធានការិយាល័យ" => "Head of Office",
    "System Administrator" => "System Administrator",
    "Institute Director" => "Institute Director"
];

$new_km = [
    "System Administrator" => "អ្នកគ្រប់គ្រងប្រព័ន្ធ",
    "Institute Director" => "នាយកវិទ្យាស្ថាន",
    "លោកគ្រូ-អ្នកគ្រូ" => "លោកគ្រូ-អ្នកគ្រូ",
    "ប្រធានការិយាល័យ" => "ប្រធានការិយាល័យ"
];

foreach ($new_en as $key => $val) {
    $en_data[$key] = $val;
}

foreach ($new_km as $key => $val) {
    $km_data[$key] = $val;
}

file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($km_file, json_encode($km_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Role language files updated successfully!";
