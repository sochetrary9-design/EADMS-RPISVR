<?php
$en_file = "lang/en.json";
$km_file = "lang/km.json";

$en_data = json_decode(file_get_contents($en_file), true);
$km_data = json_decode(file_get_contents($km_file), true);

$new_translations = [
    "Staff and Teacher Profiles" => "ប្រវត្តិរូបមន្ត្រី និងគ្រូបង្រៀន",
    "Staff and Officials" => "បុគ្គលិក និងមន្ត្រី",
    "EADMS / Staff Profiles" => "EADMS / ប្រវត្តិរូបមន្ត្រី",
    "Manage and search for all staff details." => "គ្រប់គ្រងនិងស្វែងរកព័ត៌មានលម្អិតរបស់បុគ្គលិកទាំងអស់។",
    "-- All Offices/Departments --" => "-- ការិយាល័យទាំងអស់ --",
    "Search name or ID..." => "ស្វែងរកឈ្មោះ ឬ អត្តលេខ...",
    "Search" => "ស្វែងរក",
    "Create Profile" => "បង្កើតប្រវត្តិរូប",
    "No staff/teacher data available." => "មិនមានទិន្នន័យមន្ត្រី/គ្រូទេ។",
    "No Role" => "គ្មានតួនាទី",
    "No Department" => "គ្មានការិយាល័យ",
    "Education Level:" => "កម្រិតវប្បធម៌៖",
    "View Profile" => "មើលប្រវត្តិរូប",
    "Staff and Teacher Profiles List" => "បញ្ជីប្រវត្តិរូបមន្ត្រី និងគ្រូបង្រៀន"
];

foreach ($new_translations as $en_key => $km_val) {
    $en_data[$en_key] = $en_key;
    $km_data[$en_key] = $km_val;
}

file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($km_file, json_encode($km_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "JSON updated successfully!";
