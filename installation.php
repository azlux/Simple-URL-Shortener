<?php
include("inc/bdd.php");

function installation_table_exists($connexion, $table) {
    if (DATABASE_TYPE === 'mysql') {
        $query = $connexion->prepare(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?'
        );
    }
    else {
        $query = $connexion->prepare(
            "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = ?"
        );
    }

    $query->execute(array($table));
    return $query->fetchColumn() !== false;
}

try {
    $shortener_exists = installation_table_exists($connexion, 'shortener');
    $users_exists = installation_table_exists($connexion, 'users');

    if ($shortener_exists && $users_exists) {
        http_response_code(403);
        exit('Installation is disabled because the database is already initialized.');
    }

    $connexion->exec("
    CREATE TABLE IF NOT EXISTS `shortener` (
      `short` char(".URL_SIZE.") NOT NULL,
      `url` varchar(700) NOT NULL,
      `comment` char(50) DEFAULT NULL,
      `views` int(11) DEFAULT NULL,
      `username` varchar(25) DEFAULT NULL,
      `date` datetime NOT NULL,
      PRIMARY KEY (`short`)
      );
    ");
    $connexion->exec("
    CREATE TABLE IF NOT EXISTS `users` (
      `username` varchar(25) NOT NULL,
      `password` char(128) NOT NULL,
      `email` varchar(255) NOT NULL,
      `token` char(15) NOT NULL,
      `admin` tinyint(1) NOT NULL DEFAULT '0'
      );
    ");
}
catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Installation failed.');
}

echo 'Installation complete. The installer is now disabled.';
