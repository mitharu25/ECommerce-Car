<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Car - Login</title>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/style/style.css') ?>" />
</head>
<body>
    <div class="speed"></div>
    <div class="welcome">Welcome back! Please enter your Username & Password <br>
        <?= $this->session->flashdata('msg'); ?>
        <div style="color:red;"><?=validation_errors()?></div>
    </div>
    <form action="" method="post">
    <div id="username">
        <div class="rectangle">
            <img src="<?= base_url('assets/style/user.png'); ?>" class="user">
            <input type="text" name="username" class="username" placeholder="USERNAME" required>
        </div>
    </div>
    <div id="password">
        <div class="rectangle2">
            <img src="<?= base_url('assets/style/lock.png'); ?>" class="user">
            <input type="password" name="password" class="username" placeholder="PASSWORD" required>
        </div>
    </div>
    <input type="submit" name="login" value="LOGIN" class="loginbtn submit">
    </form>
    <a href="<?=site_url('Login/register')?>" class="btnregis registext">REGISTER</a>
    <!-- <a href=""><p class="forgot">Forgot password?</p></a> -->
</body>
</html>