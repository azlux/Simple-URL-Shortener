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
elseif (isset($_POST['deleteRange']) && $_POST['deleteRange'] !== '') {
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
<main class="list-page">
    <h1>List of shortened links</h1>
    <div class="table-responsive">
        <table id="list" class="table table-striped table-hover">
            <caption class="sr-only">Shortened links</caption>
            <thead>
            <tr>
                <th scope="col">Short link</th>
                <th scope="col">Original link</th>
                <th scope="col">Total views</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
    <tbody>
    <?php

    $list = $connexion->prepare('SELECT * FROM shortener WHERE username= ? ORDER BY date DESC;');
    $list->execute(array($username));
    $has_links = false;

    while ($row = $list->fetch(PDO::FETCH_ASSOC)) {
        $has_links = true;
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
                <button type="submit" class="btn btn-link btn-action" title="Delete" aria-label="Delete link <?php echo html_escape($short, true); ?>">
                    <img src="assets/img/delete-icon.png" alt=""/>
                </button>
            </form>
        </td>
    </tr>
<?php
    }
    if (!$has_links) {
?>
    <tr>
        <td colspan="4" class="empty-state">No shortened links yet.</td>
    </tr>
<?php
    }
    $list->closeCursor();
?>

            </tbody>
        </table>
    </div>
    <section id="content" class="form action" aria-labelledby="delete-links-title">
        <h2 id="delete-links-title">Delete old links</h2>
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
    </section>
</main>
<?php include 'inc/footer.php';?>
