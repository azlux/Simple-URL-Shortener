<?php

include 'inc/bdd.php';
session_start(['cookie_lifetime' => '1728000', 'name' => 'shortener', 'cookie_httponly' => true,'cookie_secure' => true]);

if(!empty($_SESSION['username'])){
    $username = $_SESSION['username'];
    $token = $_SESSION['token'];
}
if (PUBLIC_INSTANCE == 'true' and empty($username)){
    $username = 'UNKNOWN';
}

function truncate_comment($comment) {
    if ($comment === null) {
        return null;
    }

    if (preg_match('/^.{0,50}/us', $comment, $matches)) {
        return $matches[0];
    }

    return substr($comment, 0, 50);
}

function short($connexion, $username, $url, $custom, $comment) {
    if (is_valid_http_url($url)) {
        $unic = 0;
        
        # Check if custom already exist
        if (!empty($custom)) {
            $verify_url = $connexion->prepare("SELECT * FROM shortener WHERE short=?");
            $verify_url->execute(array($custom));
            
            if (count($verify_url->fetchAll((PDO::FETCH_ASSOC))) == 0) {
                $unic = 1;
                $url_shortened = $custom;
            }
        }
        
        while ($unic == 0) {
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $url_shortened = '';
            for ($i = 0; $i < URL_SIZE; $i++) { // Generate the short url
                $url_shortened .= $characters[rand(0, strlen($characters) - 1)];
            }

            # Check if already exist
            $verify_url = $connexion->prepare("SELECT * FROM shortener WHERE short=?");
            $verify_url->execute(array($url_shortened));
            
            if (count($verify_url->fetchAll((PDO::FETCH_ASSOC))) == 0) {
                $unic = 1;
            }
        }
        
        $comment = truncate_comment($comment);
        $req = $connexion->prepare('INSERT INTO shortener(short,url,comment,username,date,views) VALUES (?,?,?,?,?,?)');
        $req->execute(array($url_shortened, $url, $comment, $username, date("Y-m-d H:i:s"), '0'));

        $req->closeCursor();
        return $url_shortened;
    }
    else {
        echo 'Wrong URL';
        exit;
    }
}


if (!empty($_GET['url'])) { // GET if bookmark used or API (with token if connected)
    $url = $_GET['url'];
    
    if (empty($_GET['comment'])) {
        $comment = NULL;
    }
    else {
        $comment = $_GET['comment'];
    }

    if (!empty($_GET['token']) and (PUBLIC_INSTANCE != 'true')) { //If token post, search the user to allow the shorten in case of private server
        $req = $connexion->prepare('SELECT * FROM users where token = ?');
        $req->execute(array($_GET['token']));
        $res_user = $req->fetch(PDO::FETCH_ASSOC);
        if ($res_user and !empty($_GET['url'])) { //token is valid
           $url_shortened = short($connexion, $res_user['username'], $url, NULL, $comment);
        }
    }
    elseif (PUBLIC_INSTANCE == 'true') {
        $url_shortened = short($connexion, $username, $url, NULL, $comment);
    }
    else {
        header('Location: ' . DEFAULT_URL);
    }
}
else { // POST if webpage used
    if (empty($username)) { // Not connect and not a public shortener
        if (!empty($_POST['is_short_free'])) {
            http_response_code(403); // 403 for the API is better than redirect
        }
        else {
            header('Location: ' . DEFAULT_URL);
        }
        exit();
    }
    if (!empty($_POST['is_short_free'])) {
        $verify_url = $connexion->prepare("SELECT * FROM shortener WHERE short=?");
        $verify_url->execute(array($_POST['is_short_free']));
        header('Content-type: application/json');
        if (count($verify_url->fetchAll((PDO::FETCH_ASSOC))) == 0) {
            echo json_encode(array('ok'=>true));
            exit;
        }
        else {
            echo json_encode(array('ok'=>false));
            exit;
        }
    }

    if (empty($_POST['url'])) { // nothing to short
        header('Location: ' . DEFAULT_URL);
        exit();
    }

    csrf_validate();

    $url = $_POST['url'];
    $comment = (!empty($_POST['comment'])) ? $_POST['comment'] : NULL;
    $custom = (!empty($_POST['custom'])) ? $_POST['custom'] : NULL;
    $url_shortened = short($connexion, $username, $url, $custom, $comment);
}
if (!isset($url_shortened)) {
    header('Location: ' . DEFAULT_URL);
    exit();
}

$new_url = DEFAULT_URL . '/' . $url_shortened;
include 'inc/header.php';
echo '
    <main id="content">
        <div id="site">
            <a href=".">Shortener</a>
        </div>

        <div id="shortened">
            <h1>URL shortened</h1>
            <a id="newURL" href="' . html_escape($new_url) . '">' . html_escape($new_url) . '</a>
        </div>

        <div id="credits">
            Shortener by Azlux
        </div>
        <script>
            window.prompt("Copy to clipboard: Ctrl+C, Enter", ' . js_escape($new_url) . ');
        </script>
    </main>';
include 'inc/footer.php';

