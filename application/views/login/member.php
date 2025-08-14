<!DOCTYPE html>
<html lang="en">
<head>
    <title>Car - Register Member</title>
    <link href="<?php echo base_url('assets/style/regis.css') ?>" rel="stylesheet">
</head>
<body>
    <div class="gr1">
        <div class="texto2">
            <p>SIGN UP MEMBER</p>
            <p style="font-size: 19px;">If you already have an account register</p>
            <p style="font-size: 20px;">You Can <a href="<?=base_url()?>" style="color: yellow;">Login Here !</a></p>
        </div>
    </div>
    <div class="container">
    <div class="form-container">
        <form action="" method="post">
            <br>
            <label for="1">Fullname</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/org.png') ?>" alt="Icon">
                </span>
                <input type="text" id="1" name="Fullname" class="transparent-textarea" placeholder="Enter your Fullname" required>
            </div>
            <br>
            <label for="2">Email</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/Vector.png') ?>" alt="Icon">
                </span>
                <input type="email" id="2" name="Email" class="transparent-textarea" placeholder="Enter your Email Address" required>
            </div>
            <br>
            <label for="3">Phone</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/phone.png') ?>" alt="Icon">
                </span>
                <input type="text" id="3" name="Phone" class="transparent-textarea" placeholder="Enter your Phone" required>
            </div>
            <br>
            <label for="6">Country</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/countries.png') ?>" alt="Icon">
                </span>
                <input type="text" id="6" name="Country" class="transparent-textarea" placeholder="Enter your Country" required>
            </div>
            <br>
            <label for="7">Address</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/address.png') ?>" alt="Icon">
                </span>
                <input type="text" name="Address" id="7" class="transparent-textarea" placeholder="Enter your Address" required>
            </div>
            <br>
            <label for="4">Username</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/user.png') ?>" alt="Icon">
                </span>
                <input type="text" id="4" name="Username" class="transparent-textarea" placeholder="Enter your Username" required>
            </div>
            <br>
            <label for="5">Password</label>
            <div class="input-with-icon">
                <span class="icon">
                <img src="<?php echo base_url('assets/style/lock.png') ?>" alt="Icon">
                </span>
                <input type="password" id="5" name="Password" class="transparent-textarea" placeholder="Enter your Password" required>
            </div>
            <br><br>
            <button type="submit"  name="submit" value="submit" class="btn4 regsitersub" style="background-color: #C10C99;">Register</button>
        </form>
    </div>
    </div>
</body>
</html>