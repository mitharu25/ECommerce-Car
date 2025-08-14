<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/css3/style.css') ?>" rel="stylesheet">

<!-- <link href="<?php echo base_url('assets/css3/style.css') ?>" rel="stylesheet">
<?php foreach($cars as $car) { ?>
<div class="col py-2 container-fluid py-2">
<div class="container">
  <img src="<?=base_url('uploads/car/'.$car->Photo);?>"" class="card-image">
  <h1> <?=$car->Name_Car?></h1>
                <p class="p5"><b>Brand : <?=$car->Brand?><br/>
                    Type : <?=$car->Type?>
                </b></p>
                <button class="btn outline">DETAILS</button>
                <button class="btn fill"><a href="<?=site_url('order/ordered/'.$car->Id_Car)?>">BUY NOW</a></button>
</div>
</div>
<?php } ?>  -->

<div class="container py-1" style="width:80%;">

<div class="row col-lg-12">
<?php foreach($cars as $car) { ?>  
    <div class="col-md-6 py-2">
        <div class="container2">
            <div class="wrapper">
            <img src="<?=base_url('uploads/car/'.$car->Photo);?>" class="banner-image">
            <h1>
                <?php foreach($photo as $row) { ?> 
                  <?php if ($row->Name_Car == $car->Name_Car) : ?>
                    <img src="<?=base_url('uploads/brand/'.$row->Photo);?>" style="width:60px; height:37px;">
                  <?php endif; ?>
                <?php } ?> 
                <?=$car->Name_Car?>
            </h1>
            <p class="pbuy">
                <b>Brand : <?=$car->Brand?><br>
                    Type : <?=$car->Type?></b>
            </p>
            <h4 style="color:gold;"><?=$car->Cost?>$</h4>
        </div>
        <div class="button-wrapper"> 
            <button class="btn outline" data-bs-toggle="modal" data-bs-target="#myModal<?php echo $car->Id_Car; ?>">DETAILS</button>
            <?php if ($this->session->userdata('Usertype') != 'Member') { ?>
                <a class="btn fill" href="<?=site_url('order/ordered/'.$car->Id_Car)?>" role="button">BUY NOW</a>
            <?php } else { ?>
                <a class="btn fill" href="<?=site_url('dash/ordered/'.$car->Id_Car)?>" role="button">BUY NOW</a>
            <?php } ?>
        </div>
        </div>
    </div>
<?php } ?>
</div>
</div>

<?php foreach ($cars as $car): ?>
<div id="myModal<?php echo $car->Id_Car; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Car Information</h4>
        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <b>
            <p>Name Car : <?=$car->Name_Car?></p>
            <p>Brand : <?=$car->Brand?></p>
            <p>Type : <?=$car->Type?></p>
            <p>Model : <?=$car->Model?></p>
            <p>Body Style : <?=$car->Body_Style?></p>
            <p>Engine : <?=$car->Engine?></p>
            <p>Energy : <?=$car->Energy?></p>
            <p style="color:blue;">Cost : <?=$car->Cost?>$</p>
        </b>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-bs-dismiss="modal2">Close</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

</div>
</div>
</body>
</html>