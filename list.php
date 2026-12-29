<?php
session_start(['cookie_lifetime' => '1728000', 'name' => 'shortener', 'cookie_httponly' => true,'cookie_secure' => true]);
if (!empty($_SESSION['username'])) {
    $username = $_SESSION['username'];
}
if (isset($_GET['UNKNOWN']) && isset($_SESSION['admin']) && $_SESSION['admin'] == '1') {
    $username = 'UNKNOWN';
}
include 'inc/bdd.php';
header("Cache-Control: no-cache, must-revalidate");

if (empty($_SESSION['username'])) {
    header('Location: ' . DEFAULT_URL);
    exit();
}

$action = $username == 'UNKNOWN' ? 'list.php?UNKNOWN' : 'list.php';

if (isset($_POST['delete']) && is_string($_POST['delete']) && $_POST['delete'] !== '') {
    csrf_validate();
    $req = $connexion->prepare('DELETE FROM shortener WHERE username= ? AND short = ?');
    $req->execute(array($username, $_POST['delete']));
    $req->closeCursor();
}
elseif (!empty($_POST['deleteRange'])) {
    csrf_validate();
    $days = filter_var($_POST['deleteRange'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 0)));
    if ($days === false) {
        http_response_code(400);
        exit('Invalid delete range.');
    }

    $date = new DateTime("UTC");
    $date->modify('-' . $days . ' day');
    $date = $date->format('Y-m-d H:i:s');
    if (!empty($_POST['keepBM']) && $_POST['keepBM'] == "true") {
        $req = $connexion->prepare('DELETE FROM shortener WHERE username= ? AND date < ? and comment is NULL');
        $req->execute(array($username, $date));
    }
    else {
        $req = $connexion->prepare('DELETE FROM shortener WHERE username= ? AND date < ?');
        $req->execute(array($username, $date));
    }
    $req->closeCursor();
}
include 'inc/header.php';
?>
<button class="btn" onclick="window.location.href = 'list.php?UNKNOWN'">Get link from no connected people</button>
    <table id="list" class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Short link</th>
                <th>Original link</th>
                <th>Total views</th>
                <th></th>
            </tr>
        </thead>
    <tbody>
    <?php

    $list = $connexion->prepare('SELECT * FROM shortener WHERE username= ? ORDER BY date DESC;');
    $list->execute(array($username));

    while ($row = $list->fetch(PDO::FETCH_ASSOC)) {
        $short = $row['short'];
        $views = $row['views'];
        $comment = $row['comment'];
        $url = $row['url'];

        $linkUrl = sprintf("./%s", $short);
?>
    <tr>
        <td>
            <a href="<?php echo html_escape($linkUrl) ?>">
                <?php echo html_escape($short); ?>
            </a>
        </td>
        <td>
            <div><?php echo html_escape($comment); ?></div>
            <a href="<?php echo html_escape($linkUrl); ?>">
                <?php echo html_escape($url); ?>
            </a>
        </td>
        <td>
            <?php echo html_escape($views); ?>
        </td>
        <td>
            <form method="post" action="<?php echo html_escape($action); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="delete" value="<?php echo html_escape($short, true); ?>">
                <button type="submit" class="btn btn-link btn-action" title="Delete">
                    <img src="assets/img/delete-icon.png" alt="Delete"/>
                </button>
            </form>
        </td>
    </tr>
<?php
    }
    $list->closeCursor();
?>

    </tbody>
    </table>
    <div id="content" class="form action">
        <form class="form" action="<?php echo html_escape($action); ?>" method="post" id="formDelete">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label" for="deleteRange">Remove links older than</label>
                <div class="input-group">
                    <input class="form-input" type="number" id="deleteRange" name="deleteRange" value="30" min="0"/>
                    <span class="input-group-addon">days</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="keepBM" value="true">
                    <i class="form-icon"></i>keep URL with comments
                </label>
            </div>

            <input class="btn" type="submit" value="Delete" />
        </form>
    </div>
<?php include 'inc/footer.php';?>
