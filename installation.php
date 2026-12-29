<?php
include("inc/bdd.php");

function installation_table_exists($connexion, $table) {
    if (DATABASE_TYPE === 'mysql') {
        $query = $connexion->prepare(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?'
        );
    }
    elseif (in_array(DATABASE_TYPE, array('pgsql', 'postgres', 'postgresql'), true)) {
        $query = $connexion->prepare(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = current_schema() AND table_name = ?'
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
    CREATE TABLE IF NOT EXISTS shortener (
      short VARCHAR(".URL_SIZE.") NOT NULL,
      url VARCHAR(700) NOT NULL,
      comment VARCHAR(50) DEFAULT NULL,
      views INTEGER DEFAULT NULL,
      username VARCHAR(25) DEFAULT NULL,
      date TIMESTAMP NOT NULL,
      PRIMARY KEY (short)
      );
    ");
    $connexion->exec("
    CREATE TABLE IF NOT EXISTS users (
      username VARCHAR(25) NOT NULL,
      password VARCHAR(128) NOT NULL,
      email VARCHAR(255) NOT NULL,
      token VARCHAR(15) NOT NULL,
      admin SMALLINT NOT NULL DEFAULT 0
      );
    ");
}
catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Installation failed.');
}

echo 'Installation complete. The installer is now disabled.';
