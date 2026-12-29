<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shortener</title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="assets/css/spectre-<?php echo html_escape(WEB_THEME) ?>.css"/>
    <link rel="stylesheet" href="assets/css/icons.min.css"/>
    <link rel="stylesheet" href="assets/css/common.css"/>
</head>
<body class="<?php echo html_escape(WEB_THEME); ?>">
<div id="banner" class="flex flex-space">
    <nav class="main-nav" aria-label="Main navigation">
        <a class="btn" href="index.php">Home</a>
        <?php if (!empty($_SESSION['username'])) { ?>
            <a class="btn" href="list.php">My links</a>
            <?php if (!empty($_SESSION['admin']) && $_SESSION['admin'] == '1') { ?>
                <a class="btn" href="list.php?UNKNOWN">UNKNOWN links</a>
            <?php } ?>
        <?php } ?>
    </nav>
    <div class="account-menu">
    <?php
        if(!empty($_SESSION['username'])){
    ?>
    <div class="dropdown">
        <button class="btn btn-link dropdown-toggle" tabindex="0">Connected as <?php echo html_escape($_SESSION['username']) ?>
            <i class="icon icon-caret"></i>
        </button>
        <ul class="menu">
        <li class="menu-item">
            <button type="button" class="btn" onclick="openModal('modal-change-pwd')">Change Password</button>
        </li>
            <li class="menu-item">
            <form action="login.php" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="logout" value="1">
                <button class="btn" type="submit">Logout</button>
            </form>
            </li>
        </ul>
    </div>

    <?php
        }
        else{
    ?>
        <button type="button" class="btn" onclick="openModal('modal-login')">Login</button>
        <?php
            if (ALLOW_SIGNIN == 'true'){
        ?>
            <button type="button" class="btn" onclick="openModal('modal-signin')">Sign Up</button>
        <?php
            }
        }
    ?>
    </div>
</div>
<script>
    function closeAllModals(){
        document.querySelectorAll('.modal').forEach(m => m.classList.remove('active'))
    }

    function openModal(modalId){
        document.getElementById(modalId).classList.add('active')
    }
</script>
<div class="modal modal-sm" id="modal-login">
  <a class="modal-overlay" aria-label="Close"></a>
  <div class="modal-container">
    <div class="modal-header">
      <button type="button" class="btn btn-clear float-right" aria-label="Close"></button>
      <div class="modal-title h5">Login Form</div>
    </div>
    <div class="modal-body">
      <div class="content">
        <form action="login.php" method="POST" id="login">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label class="form-label" for="login_username">UserName</label>
            <input class="form-input" type="text" id="login_username" name="username"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="login_password">Password</label>
            <input class="form-input" type="password" id="login_password" name="password"/>
        </div>
        <input class="btn float-right" type="submit" value="Login" />
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal modal-sm" id="modal-signin">
  <a class="modal-overlay" aria-label="Close"></a>
  <div class="modal-container">
    <div class="modal-header">
      <button type="button" class="btn btn-clear float-right" aria-label="Close"></button>
      <div class="modal-title h5">Register Form</div>
    </div>
    <div class="modal-body">
      <div class="content">
        <form action="login.php?signin" method="POST" id="signin">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label class="form-label" for="register_username">UserName</label>
            <input class="form-input" type="text" id="register_username" name="username"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="register_password">Password</label>
            <input class="form-input" type="text" id="register_password" name="password"/>
        </div>
        <div class="form-group">
            <label class="form-label" for="register_email">Email</label>
            <input class="form-input" type="email" id="register_email" name="email"/>
        </div>
        <input class="btn float-right" type="submit" value="SignIn" />
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal modal-sm" id="modal-change-pwd">
  <a class="modal-overlay" aria-label="Close"></a>
  <div class="modal-container">
    <div class="modal-header">
      <button type="button" class="btn btn-clear float-right" aria-label="Close"></button>
      <div class="modal-title h5">Change Password Form</div>
    </div>
    <div class="modal-body">
      <div class="content">
        <form action="login.php?changepassword" method="POST" id="change-password">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label class="form-label" for="old_password">Old Password</label>
            <input class="form-input" type="password" id="old_password" name="old_password"/>
        </div>
                <div class="form-group">
            <label class="form-label" for="new_password">New Password</label>
            <input class="form-input" type="password" id="new_password" name="new_password"/>
        </div>
        <input class="btn float-right" type="submit" value="Login" />
        </form>
      </div>
    </div>
  </div>
</div>
<script>
	function closeAllModals(){
        document.querySelectorAll('.modal').forEach(m => m.classList.remove('active'))
    }
    function openModal(modalId){
        document.getElementById(modalId).classList.add('active')
    }
	[
		...document.querySelectorAll('.modal-overlay'),
		...document.querySelectorAll('.modal .btn-clear')
	].forEach(o => o.addEventListener('click', closeAllModals))
</script>

