<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<body>
<!-- <div class="col-sm-3">
    <br>
    <p align="center"><img src="<?=base_url('uploads/user/'.$this->session->userdata('Photo'))?>" width="200" height="200"></p>
</div>
<div class="col-sm-4">
    <br>
    <h1>das</h1>
</div> -->
<style>
    .card{
        margin-top:20px;
        margin-left:20px;
        margin-bottom: 80px;
        width:1220px;
        height:690px;
        border: 1px solid rgba(255, 255, 255, .25);
        
        border-radius: 20px;
        background-color: rgba(255, 255, 255, 0.45);
        box-shadow: 0 0 10px 5px black;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .text{
        margin-left:250px;
        margin-bottom:100px;
    }
    .center-horizontal {
    margin-left: 200px;
    margin-right: auto;
   }
</style>
<div class="card" >
    <div class="card-body">
    <img src="<?=base_url('uploads/user/'.$this->session->userdata('Photo'))?>" width="200" height="200" style="margin-top:100px;">
    <div class="text" style="margin-top:-290px; color: black;">
            <h5>Fullname</h5>
            <h6 style="color: darkblue;"><?=$this->session->userdata('Fullname')?></h6>
            <hr>
            <h5>Phone</h5>
            <h6 style="color: darkblue;"><?=$this->session->userdata('Phone')?></h6>
            <hr>
            <h5>Email</h5>
            <h6 style="color: darkblue;"><?=$this->session->userdata('Email')?></h6>
            <hr>
            <h5>Country</h5>
            <h6 style="color: darkblue;"><?=$this->session->userdata('Country')?></h6>
            <hr>
            <h5>Address</h5>
            <h6 style="color: darkblue;"><?=$this->session->userdata('Address')?></h6>
            <hr>
            <h5>Username</h5>
            <h6 style="color: darkblue;"><?=$this->session->userdata('Username')?></h6>
            <hr>
            <h5>Usertype</h5>
            <h6 style="color: green;"><?=$this->session->userdata('Usertype')?></h6>
            <hr>
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary center-horizontal" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 450px; height: 40px;">
                <b>See history order here</b>
            </button>
    </div>
    </div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">History Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php $i=1; foreach($history as $order) { ?> 
            <p style="color:blue;"><b>No <?=$i++?></b></p>
            <b>
            <p>Car : <?=$order->Car?></p>
            <p>Color : <?=$order->Color?></p>
            <p>Date : <?=$order->Date?></p>
            <p>Bank : <?=$order->Bank?></p>
            <p>Payment : <?=$order->Payment?></p>
            <p>Total Cost : <?=$order->Total_Cost?>$</p>
            <!-- <p>Status : <?=$order->Status?></p> -->
            <?php if($order->Status === "Unverified") { ?>
                <p>Status : <span style="color:red;"><?=$order->Status?></span></p>
            <?php } elseif($order->Status === "Verified") { ?>
                <p>Status : <span style="color:gold;"><?=$order->Status?></span></p>
            <?php } ?>
            </b>
            <?php if ($order->Payment == 'Credit') { ?>
                <button role="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#myModal2<?php echo $order->Id_Order;?>">
                  See Credit Info
                </button>
              <?php } else { ?>
            <?php } ?>
            <hr>
        <?php } ?> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" style="width: 100px; height: 40px;" data-bs-dismiss="modal">Back</button>
      </div>
    </div>
  </div>
</div>

<?php foreach ($history as $order): ?>
<div id="myModal2<?php echo $order->Id_Order; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Credit Information</h4>
        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <?php if($order->unpaid > 0) { ?>
            <p class="alert alert-danger"><?=$order->unpaid?> Months Remaining</p>
            <hr>
        <?php } else { ?>
            <p></p>
            <hr>
        <?php } ?>
        <?php for ($i = 1; $i <= $order->paid; $i++): ?>
            <p class="alert alert-primary"><?php echo $i; ?> Month Success ! </p>
        <?php endfor; ?>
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
</div>
</body>
</html>