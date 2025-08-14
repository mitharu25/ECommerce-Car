<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>CAR STOCK</h2>
    <hr>
    <!-- <?php 
        $Name_Car = '';
        $Stock ='';
       
        if(isset($car)) {
            $Name_Car=$car->Name_Car;
            $Stock=$car->Stock;
        }
    ?>  -->
    <form action="" method="post">
        <div class="wrapper">
            <h3><?=$Name_Car?></h3>
        </div>
        <div class="wrapper">
            <p align="center"><img src="<?=base_url('uploads/car/'.$car->Photo)?>" width="300" height="150"?></p>
            <input type="hidden" name="awal" id="awal" value="<?=$Stock?>">
        </div>
        <div class="wrapper">
            <label style="color: blue;">Amount</label>
                <select class="form-select" aria-label="Default select example"  name="jumlah" id="jumlah" required>
                    <?php 
                        for ($x = 0; $x <= 100; $x++) {
                    ?>
                        <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                    <?php } ?>
                </select>
            </div>
        <br>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="submit" value="submit" onclick="sum()">SUBMIT</button>
            <input type="hidden" name="total" id="total">
            <a href="<?=site_url('car')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
<script>
    function sum() {
    var x = document.getElementById("jumlah").value;
    var y = document.getElementById("awal").value;
    var z = parseInt(y) + parseInt(x);
    document.getElementById("total").value = z;
    }
</script>
    </form>
</div>

</div>
</div>
</body>
</html>