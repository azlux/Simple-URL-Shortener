<?php
require 'config.php';
require_once 'security.php';


if (DATABASE_TYPE === 'mysql') {
    try {
        $connexion = new PDO('mysql:host='.MYSQL_HOST.';dbname='.MYSQL_DATABASE.';charset=utf8', MYSQL_USER, MYSQL_PASSWORD);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Database connection error.');
    }
}
elseif (in_array(DATABASE_TYPE, array('pgsql', 'postgres', 'postgresql'), true)) {
    try {
        $connexion = new PDO(
            'pgsql:host=' . POSTGRES_HOST . ';port=' . POSTGRES_PORT . ';dbname=' . POSTGRES_DATABASE,
            POSTGRES_USER,
            POSTGRES_PASSWORD
        );
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Database connection error.');
    }
}
elseif (DATABASE_TYPE === 'sqlite3') {
    try {
        $connexion = new PDO("sqlite:".SQLITE3_FILE);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Database connection error.');
    }
}
else {
    error_log('Unsupported database type: ' . DATABASE_TYPE);
    http_response_code(500);
    exit('Database connection error.');
}

