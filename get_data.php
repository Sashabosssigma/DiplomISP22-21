<?php
// get_data.php

header('Content-Type: application/json');

$hallsDataPath = 'hallsData.json';
$bookingsDataPath = 'bookingsData.json';

$hallsData = file_exists($hallsDataPath) ? json_decode(file_get_contents($hallsDataPath), true) : [];
$bookingsData = file_exists($bookingsDataPath) ? json_decode(file_get_contents($bookingsDataPath), true) : [];

// Проверяем, что данные прочитаны корректно
if ($hallsData === null) $hallsData = [];
if ($bookingsData === null) $bookingsData = [];

echo json_encode([
    'halls' => $hallsData,
    'bookings' => $bookingsData
]);
?>