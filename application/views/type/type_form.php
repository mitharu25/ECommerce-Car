<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>TYPE FORM</h2>
    <hr>
    <?php 
        $type='';
       

        if(isset($types)) {
            $type=$types->Name_Type;
        }
    ?>
    <form action="" method="post">
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Name_Type" value="<?=$type?>" required>
                <div class="underline"></div>
                <label>Enter Name Type</label>
            </div>
        </div>
        <div class="wrapper">
            <div align="center">
                <div>
				    <button type="submit" class="btn btn-primary" value="SAVE" name="submit">SAVE</button>
                    <a href="<?=site_url('type')?>" class="btn btn-danger" role="button">CANCEL</a>
                </div>
            </div>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>