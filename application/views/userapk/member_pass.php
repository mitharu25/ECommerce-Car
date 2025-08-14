<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>CHANGE PASSWORD</h2>
    <?=$this->session->flashdata('msg')?>
    <hr>
    <form action="" method="post">
        <div class="wrapper">
            <div class="input-data">
                <input type="password" name="oldpassword" required>
                <div class="underline"></div>
                <label>Enter Old Password</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="password" name="newpassword" required>
                <div class="underline"></div>
                <label>Enter New Password</label>
            </div>
        </div>
        <br>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="change" value="submit">CHANGE PASSWORD</button>
            <a href="<?=site_url(base_url())?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>