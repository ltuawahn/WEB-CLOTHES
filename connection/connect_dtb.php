<?php
function connectDTB()
{
    $host = "127.0.0.1"; // dùng IP thay vì localhost
    $port = "3307";
    $username = "root";
    $password = "120204";
    $dbname = "shop";

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        $conn = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        return $conn;

    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}