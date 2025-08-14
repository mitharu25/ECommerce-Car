<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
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
    <form action="<?=site_url('brand/submit')?>" method="post" enctype="multipart/form-data">
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Name_Brand" value="<?=$Name_Brand?>" required>
                <div class="underline"></div>
                <label>Enter Name Brand</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="mb-3">
            <label for="formFile" class="form-label" style="color: blue;">Upload Photo Brand</label>
            <input class="form-control" type="file" id="formFile" name="Photo" required>
            </div>
        </div>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="kirim" value="upload">SAVE</button>
            <a href="<?=site_url('brand')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>