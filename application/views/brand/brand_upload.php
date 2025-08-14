<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>BRAND FORM</h2>
    <hr>
     <?php 
        $Name_Brand='';
        $Photo='';
       

        if(isset($brand)) {
            $Name_Brand=$brand->Name_Brand;
            $Photo=$brand->Photo;
        }
    ?> 
    <form action="" method="post" enctype="multipart/form-data">
        <div class="wrapper">
                <label style="color: blue;">CURRENT PHOTO</label>
                <br>
                <img src="<?=base_url('uploads/brand/'.$brand->Photo)?>" width="200" height="150"?>
        </div>
        <div class="wrapper">
            <div class="mb-3">
            <label for="formFile" class="form-label" style="color: blue;">New Photo Brand</label>
            <input class="form-control" type="file" id="formFile" name="Photo" required>
            </div>
        </div>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="upload" value="upload">SAVE</button>
            <a href="<?=site_url('brand')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>