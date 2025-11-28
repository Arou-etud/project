<?php

function connectDB() {
    $config = require __DIR__ . '/config.php';

    $dsn = "mysql:host=" . $config['host'] . ";dbname=" . $config['dbname'];

    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        return $pdo;

    } catch (PDOException $e) {

        // يمكن إضافة ملف "error.log" لحفظ الأخطاء
        file_put_contents('error.log', $e->getMessage() . PHP_EOL, FILE_APPEND);

        die("Database connection failed!");
    }
}
