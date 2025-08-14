<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<div class="col py-3 container-fluid py-3">
    <h2 style="font-family: serif;">TYPE LIST</h2>
    <hr>
    <?=$this->session->flashdata('msg');?>
    <div class="d-grid gap-2">
        <a href="<?=site_url('type/add')?>"  class="btn btn-info" role="button"><b>Add New Type</b></a>
    </div>
<p></p>
<table class="table table-bordered table-striped table-info">
    <thead class="table-dark">
        <tr>
            <th>No</th>     
            <th>Name Type</th>
            <th colspan="3">Action</th>
        </tr>
    </thead>
    <?php $i=1; foreach($types as $type) { ?>
        <tr>
            <td><?=$i++?></td>
            <td><?=$type->Name_Type?></td>
            <td align="center"><a href="<?=site_url('type/edit/'.$type->Type_Id)?>" class="btn btn-outline-primary" role="button">Edit</a></td>
            <td align="center"><a href="<?=site_url('type/delete/'.$type->Type_Id)?>" class="btn btn-outline-danger" role="button">Delete</a></td>
        </tr>
    <?php } ?>
</table>
</div>

</div>
</div>
</body>
</html>