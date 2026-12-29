<?php

include("inc/bdd.php");
session_start(['cookie_lifetime' => 1728000,'name' => 'shortener', 'cookie_httponly' => true,'cookie_secure' => true]);

if (isset($_POST['logout'])) {
    csrf_validate();
    session_destroy();
    header('Location: ' . DEFAULT_URL);
    exit;
}

if (isset($_GET['signin']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['email'])) {
        http_response_code(400);
        exit('Missing registration fields.');
    }

    if ($_POST['username'] == 'UNKNOWN') {
        $message = 'Username not allowed';
    }
    elseif (ALLOW_SIGNIN == 'true') {
        $options = ['cost' => 12,];
        $pwd_hash = password_hash($_POST['password'], PASSWORD_BCRYPT, $options);
        $is_admin = 0;
        $res = $connexion->query('SELECT count(*) FROM users');
        if ($res->fetch()[0] == 0) {
            $is_admin = 1;
        }
        $req = $connexion->prepare('INSERT INTO users (username, password, email, token, admin) VALUES (?,?,?,?,?)');
        $req->execute(array($_POST['username'], $pwd_hash, $_POST['email'], bin2hex(random_bytes(7)), $is_admin));
        $message = 'ACCOUNT CREATED.';
    }
    else {
        $message = 'FAILED.';
    }

    header("refresh:5;url=" . DEFAULT_URL);
    echo $message;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['changepassword'])) {
    csrf_validate();

    if (empty($_POST['username']) || empty($_POST['password'])) {
        http_response_code(400);
        exit('Missing login fields.');
    }

    $req = $connexion->prepare('SELECT * FROM users where username=?');
    $req->execute(array($_POST['username']));
    $user = $req->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        $_SESSION['token'] = $user['token'];
        $_SESSION['admin'] = $user['admin'];
        header('Location: ' . DEFAULT_URL);
    }
    else {
        http_response_code(403);
    }
    exit;
}

if (!empty($_SESSION['username']) && isset($_GET['changepassword']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    if (empty($_POST['old_password']) || empty($_POST['new_password'])) {
        http_response_code(400);
        exit('Missing password fields.');
    }

    $req = $connexion->prepare('SELECT password FROM users WHERE username = ?');
    $req->execute(array($_SESSION['username']));
    $user = $req->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($_POST['old_password'], $user['password'])) {
        http_response_code(403);
        exit('Invalid old password.');
    }

    $options = ['cost' => 12,];
    $pwd_hash = password_hash($_POST['new_password'], PASSWORD_BCRYPT, $options);
    $req = $connexion->prepare('UPDATE users SET password = ? WHERE username = ?');
    $req->execute(array($pwd_hash, $_SESSION['username']));

    header("refresh:5;url=" . DEFAULT_URL);
    echo "PASSWORD UPDATED";
    exit;
}

header('Location: ' . DEFAULT_URL);
