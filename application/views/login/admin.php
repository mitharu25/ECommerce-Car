<!DOCTYPE html>
<html lang="en">
<head>
    <title>Car - Register Admin</title>
    <link href="<?php echo base_url('assets/style/regis.css') ?>" rel="stylesheet">
</head>
<body>
    <div class="gr1">
        <div class="texto2">
            <p>SIGN UP ADMIN</p>
            <p style="font-size: 19px;">If you already have an account register</p>
            <p style="font-size: 20px;">You Can <a href="<?=base_url()?>" style="color: yellow;">Login Here !</a></p>
        </div>
    </div>
    <div class="container">
    <div class="form-container">
        <form action="">
            <br>
            <label for="1">Fullname</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/org.png') ?>" alt="Icon">
                </span>
                <input type="text" id="1" class="transparent-textarea" placeholder="Enter your Fullname" required>
            </div>
            <br>
            <label for="2">Email</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/Vector.png') ?>" alt="Icon">
                </span>
                <input type="email" id="2" class="transparent-textarea" placeholder="Enter your Email Address" required>
            </div>
            <br>
            <label for="3">Phone</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/phone.png') ?>" alt="Icon">
                </span>
                <input type="text" id="3" class="transparent-textarea" placeholder="Enter your Phone" required>
            </div>
            <br>
            <label for="4">Username</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/user.png') ?>" alt="Icon">
                </span>
                <input type="text" id="4" class="transparent-textarea" placeholder="Enter your Username" required>
            </div>
            <br>
            <label for="5">Password</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/lock.png') ?>" alt="Icon">
                </span>
                <input type="password" id="5" class="transparent-textarea" placeholder="Enter your Password" required>
            </div>
            <br>
            <label for="6">Code Vertification</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/cyber.png') ?>" alt="Icon">
                </span>
                <input type="password" id="6" class="transparent-textarea" placeholder="Enter The Code" style="color: red;" required>
            </div>
            <br><br>
            <input type="submit" name="" value="REGISTER" class="btn4 regsitersub" style="background-color: #C10C99;">
        </form>
    </div>
    </div>
</body>
</html>