<?php
$en_file = "lang/en.json";
$km_file = "lang/km.json";

$en_data = file_exists($en_file) ? json_decode(file_get_contents($en_file), true) : [];
$km_data = file_exists($km_file) ? json_decode(file_get_contents($km_file), true) : [];

$new_translations = [
    "System Logs" => "កំណត់ហេតុប្រព័ន្ធ",
    "EADMS / Security Logs" => "EADMS / កំណត់ហេតុសុវត្ថិភាព",
    "Security Logs" => "កំណត់ហេតុសុវត្ថិភាព",
    "High security reference for directors and system administrators." => "ឯកសារយោងសុវត្ថិភាពកម្រិតខ្ពស់សម្រាប់នាយក និងអ្នកគ្រប់គ្រងប្រព័ន្ធ។",
    "Search..." => "ស្វែងរក...",
    "DATE" => "កាលបរិច្ឆេទ",
    "USER" => "អ្នកប្រើប្រាស់",
    "ACTION" => "សកម្មភាព",
    "ATTACHMENT" => "ឯកសារភ្ជាប់",
    "IP ADDRESS" => "អាសយដ្ឋាន IP",
    "CREATE" => "បង្កើតថ្មី",
    "UPDATE" => "កែប្រែ",
    "VIEW" => "មើលប្រវត្តិរូប",
    "approved" => "អនុម័ត"
];

foreach ($new_translations as $en_key => $km_val) {
    // Maintain English keys pointing to themselves if missing
    if (!isset($en_data[$en_key])) {
        $en_data[$en_key] = $en_key;
    }
    // Set Khmer translation
    $km_data[$en_key] = $km_val;
}

file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($km_file, json_encode($km_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "JSON language files updated successfully!";
