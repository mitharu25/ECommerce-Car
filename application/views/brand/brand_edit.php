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
    <form action="" method="post">
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Name_Brand" value="<?=$Name_Brand?>" required>
                <div class="underline"></div>
                <label>Enter New Name</label>
            </div>
        </div>
        <br>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="submit" value="submit">SAVE</button>
            <a href="<?=site_url('brand')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>