<?php
// Copy this file to database.php. Never commit real production credentials.
$host = '127.0.0.1';
$dbname = 'uday_portfolio';
$username = 'root';
$password = ''; // Change this if you set a MySQL password in XAMPP.
$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
return new PDO($dsn, $username, $password, $options);
