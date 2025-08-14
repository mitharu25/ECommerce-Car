<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<div class="col py-3 container-fluid py-3">
    <h2 style="font-family: serif;">BRAND LIST</h2>
    <hr>
    <?=$this->session->flashdata('msg');?>
<div class="d-grid gap-2">
    <a href="<?=site_url('brand/add')?>"  class="btn btn-info" role="button"><b>Add new brand</b></a>
</div>
<p></p>
<table class="table table-bordered table-striped table-info">
    <thead class="table-dark text-center">
        <tr>
            <th>No</th>     
            <th>Name Brand</th>
            <th>Photo</th>
            <th colspan="3">Action</th>
        </tr>
    </thead>
    <?php $i=1; foreach($complaints as $brand) { ?> 
        <tbody class="text-center">
        <tr>
            <td><?=$i++?></td>
            <td><?=$brand->Name_Brand?></td>
            <td ><img src="<?=base_url('uploads/brand/'.$brand->Photo)?>" width="60" height="60"?></td>
            <td>
                <a href="<?=site_url('brand/edit/'.$brand->Id_Brand)?>" class="btn btn-outline-primary" role="button">Edit Name Brand</a>
                <a href="<?=site_url('brand/changephoto/'.$brand->Id_Brand)?>" class="btn btn-outline-primary" role="button">Change Photo</a>
                <a href="<?=site_url('brand/delete/'.$brand->Id_Brand)?>" class="btn btn-outline-danger" role="button" onclick="return confirm('Are you sure?')">Delete</a> 
            </td>
        </tr>
        </tbody>
    <?php } ?> 
</table>
</div>

</div>
</div>
</body>
</html>