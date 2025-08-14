<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<body>

    <div class="col py-3 container-fluid py-3">
        <h2 style="font-family: serif;">CAR LIST</h2>
        <hr>
        <?= $this->session->flashdata('msg'); ?>
        <div class="d-grid gap-2">
            <a href="<?=site_url('car/add')?>"  class="btn btn-info" role="button"><b>Add new car</b></a>
        </div>
        <p></p>
        <table class="table table-bordered table-striped table-info">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Name Car</th>
                    <th>Brand</th>
                    <th>Type</th>
                    <th>Cost ($)</th>
                    <th>Photo</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th colspan="3">Action</th>
                </tr>
            </thead>
            <?php $i=1; foreach($complaints as $car) { ?> 
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$car->Name_Car?></td>
                    <td><?=$car->Brand?></td>
                    <td><?=$car->Type?></td>
                    <td><?=$car->Cost?></td>
                    <td><img src="<?=base_url('uploads/car/'.$car->Photo)?>" width="100" height="70"?></td>
                    <td><?=$car->Stock?></td>
                    <td><?=$car->Status?></td>
                    <td><button role="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#myModal2<?php echo $car->Id_Car;?>">Detail</button></td>
                    <td><a href="<?=site_url('car/stok/'.$car->Id_Car)?>" class="btn btn-outline-warning" role="button">Add Stock</a></td>
                    <td><a href="<?=site_url('car/delete/'.$car->Id_Car)?>" class="btn btn-outline-danger" role="button" onclick="return confirm('Are you sure?')">Delete</a></td>
                </tr>
            <?php } ?> 
        </table>
    </div>

<?php $i=1; foreach($complaints as $car) { ?> 
<div id="myModal2<?php echo $car->Id_Car; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Detail</h4>
        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <b>
            <p align="center"><img src="<?=base_url('uploads/car/'.$car->Photo)?>" width="300" height="170"?></p>
            <p>Car : <?=$car->Name_Car?></p>
            <p>Brand : <?=$car->Brand?></p>
            <p>Type : <?=$car->Type?></p>
            <p>Model : <?=$car->Model?></p>
            <p>Body Style : <?=$car->Body_Style?></p>
            <p>Engine : <?=$car->Engine?></p>
            <p>Energy : <?=$car->Energy?></p>
            <p>Cost : <?=$car->Cost?>$</p>
            <p>Stock : <?=$car->Stock?></p>
            <p>Status : <?=$car->Status?></p>
            <p>
                <a href="<?=site_url('car/edit/'.$car->Id_Car)?>" class="btn btn-outline-primary" role="button">Edit Car</a></p>
                <a href="<?=site_url('car/changephoto/'.$car->Id_Car)?>" class="btn btn-outline-secondary" role="button">Change Photo</a>
            </p>
        </b>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php } ?>

    </div>
    </div>
</body>

</html>