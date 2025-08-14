<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>USER FORM</h2>
    <hr>
    <?php
    $Fullname = '';
    $Phone = '';
    $Email = '';
    $Country = '';
    $Address = '';
    $Username = '';
    $Usertype = '';
    $Photo = '';

    if (isset($user)) {
        $Fullname = $user->Fullname;
        $Phone = $user->Phone;
        $Email = $user->Email;
        $Country = $user->Country;
        $Address = $user->Address;
        $Username = $user->Username;
        $Usertype = $user->Usertype;
        $Photo = $user->Photo;
    }
    ?>
    <form action="" method="post">
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Fullname" value="<?=$Fullname?>" required>
                <div class="underline"></div>
                <label>Enter Fullname</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Phone" value="<?=$Phone?>" required>
                <div class="underline"></div>
                <label>Enter Phone</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="email" name="Email" value="<?=$Email?>" required>
                <div class="underline"></div>
                <label>Enter Email .. @abc.com</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Country" value="<?=$Country?>" required>
                <div class="underline"></div>
                <label>Enter Country</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Address" value="<?=$Address?>" required>
                <div class="underline"></div>
                <label>Enter Address</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Username" value="<?=$Username?>" required>
                <div class="underline"></div>
                <label>Enter Username</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="password" name="Password" required>
                <div class="underline"></div>
                <label>Enter Password</label>
            </div>
        </div>
        <div class="wrapper">
            <label style="color: blue;">Choose Usertype</label>
            <br><br>
        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="Usertype" value="Member" <?=$Usertype=='Member'?'checked':''?> id="btnradio1" autocomplete="off" required>
            <label class="btn btn-outline-primary" for="btnradio1">Member</label>
            <input type="radio" class="btn-check" name="Usertype" value="Admin" <?=$Usertype=='Admin'?'checked':''?> id="btnradio2" autocomplete="off" required>
            <label class="btn btn-outline-primary" for="btnradio2">Admin</label>
        </div>
        </div>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="submit" value="submit">SAVE</button>
            <a href="<?=site_url('user')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>

</html>