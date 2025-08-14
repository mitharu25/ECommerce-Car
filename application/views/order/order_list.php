<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<body>

    <div class="col py-3 container-fluid py-3">
        <h2 style="font-family: serif;">ORDER LIST</h2>
        <hr>
        <?= $this->session->flashdata('msg'); ?>
        <p></p>
        <table class="table table-bordered table-striped table-info">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Car</th>
                    <th>Color</th>
                    <th>Name Order</th>
                    <th>Date</th>
                    <th>Bank</th>
                    <th>Payment</th>
                    <th>Total Cost</th>
                    <th>Status</th>
                    <th colspan="3">Action</th>
                </tr>
            </thead>
            <?php $i=1; foreach($complaints as $order) { ?> 
            <tbody class="text-center">
            <?php if ($order->View == 'Tampil') { ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$order->Car?></td>
                    <td><?=$order->Color?></td>
                    <td><?=$order->Name_Order?></td>
                    <td><?=$order->Date?></td>
                    <td><?=$order->Bank?></td>
                    <td><?=$order->Payment?></td>
                    <td><?=$order->Total_Cost?></td>
                    <td><?=$order->Status?></td>
                    <td><button role="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#myModal2<?php echo $order->Id_Order;?>">Detail</button></td>
                    <td>
                    <?php if ($order->Payment == 'Credit') { ?>
                        <button role="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#myModal<?php echo $order->Id_Order;?>">
                            Credit Info
                        </button>
                    <?php } else { ?>
                        <a class="btn btn-dark" style="color="red" role="button" disable>Credit Info</a>
                    <?php } ?>
                    </td>
                    <?php if ($order->Status == 'Verified') { ?>
                        <td><a href="<?=site_url('order/remove/'.$order->Id_Order)?>" class="btn btn-outline-danger" role="button" onclick="return confirm('Are you sure?')">Remove</a></td>    
                    <?php } else { ?>
                        <td><a class="btn btn-dark" role="button">Remove</a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
            </tbody>
            <?php } ?> 
        </table>
    </div>

<?php foreach ($complaints as $order): ?>
<div id="myModal<?php echo $order->Id_Order; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Credit Information</h4>
        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <?php if($order->unpaid > 0) { ?>
            <p class="alert alert-danger"><?=$order->unpaid?> Months Remaining <a href="<?=site_url('order/paid/'.$order->Id_Order)?>" class="btn btn-primary" style="float: right; margin-top:-7px;" role="button" onclick="return confirm('Are you sure want paid this?, before do please check confirmation')">Pay one month</a></p>
            <hr>
        <?php } else { ?>
            <p></p>
            <hr>
        <?php } ?>
        <?php for ($i = 1; $i <= $order->paid; $i++): ?>
            <p class="alert alert-primary"><?php echo $i; ?> Month Success ! <!-- <a href="<?=site_url('order/unpaid/'.$order->Id_Order)?>" class="btn btn-danger" style="float: right; margin-top:-7px;" onclick="return confirm('Are you sure want cancel paid this month?')">X</a> --></p>
        <?php endfor; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php foreach ($complaints as $order): ?>
<div id="myModal2<?php echo $order->Id_Order; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Detail</h4>
        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <b>
            <p>Car : <?=$order->Car?></p>
            <p>Color : <?=$order->Color?></p>
            <p>Name Order : <?=$order->Name_Order?></p>
            <p>Phone : <?=$order->Phone?></p>
            <p>Email : <?=$order->Email?></p>
            <p>Country : <?=$order->Country?></p>
            <p>Address : <?=$order->Address?></p>
            <p>Date : <?=$order->Date?></p>
            <p>Bank : <?=$order->Bank?></p>
            <p>Payment : <?=$order->Payment?></p>
            <p>Total Cost : <?=$order->Total_Cost?>$</p>
            <?php if($order->Status === "Unverified") { ?>
                <p>Status : <span style="color:red;"><?=$order->Status?></span></p>
            <?php } elseif($order->Status === "Verified") { ?>
                <p>Status : <span style="color:gold;"><?=$order->Status?></span></p>
            <?php } ?>
            <?php if($order->Status === "Unverified") { ?>
                <td><a href="<?=site_url('order/verify/'.$order->Id_Order)?>" class="btn btn-primary" role="button" onclick="return confirm('Are you sure want verify?, this cannot be edited')">Verified</a></td>
            <?php } elseif($order->Status === "Verified") { ?>
                <p></p>
            <?php } ?>
        </b>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

    </div>
    </div>
</body>

</html>