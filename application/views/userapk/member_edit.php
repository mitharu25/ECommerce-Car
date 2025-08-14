<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>EDIT USER</h2>
    <hr>
    <?php
    $Fullname = '';
    $Phone = '';
    $Email = '';
    $Username = '';

    if (isset($member)) {
        $Fullname = $member->Fullname;
        $Phone = $member->Phone;
        $Email = $member->Email;
        $Username = $member->Username;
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
                <input type="text" name="Username" value="<?=$Username?>" required>
                <div class="underline"></div>
                <label>Enter Username</label>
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