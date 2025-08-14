<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>UPLOAD PHOTO</h2>
    <?=$this->session->flashdata('msg')?>
    <hr>
    <?=$this->session->flashdata('msg')?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="wrapper">
                <label style="color: blue;">CURRENT PHOTO</label>
                <br>
                <img src="<?=base_url('uploads/user/'.$this->session->userdata('Photo'))?>" width="170" height="150"?>
        </div>
        <div class="wrapper">
            <div class="mb-3">
            <label for="formFile" class="form-label" style="color: blue;">New Photo Profil</label>
            <input class="form-control" type="file" id="formFile" name="photo" required>
            </div>
        </div>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="upload" value="upload">SAVE</button>
            <a href="<?=site_url('dash/profil')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>