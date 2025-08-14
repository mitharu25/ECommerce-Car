<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/style/form.css') ?>" rel="stylesheet">
<div class="col py-3 container-fluid py-3">
    <h2>CAR FORM</h2>
    <hr>
    <!-- <?php 
        $Name_Car='';
        $Brand ='';
        $Type ='';
        $Model ='';
        $Body_Style ='';
        $Engine ='';
        $Energy ='';
        $Cost ='';
        $Stock ='';
       
        if(isset($car)) {
            $Name_Car=$car->Name_Car;
            $Brand=$car->Brand;
            $Type=$car->Type;
            $Model=$car->Model;
            $Body_Style=$car->Body_Style;
            $Engine=$car->Engine;
            $Energy=$car->Energy;
            $Cost=$car->Cost;
            $Stock=$car->Stock;
        }
    ?>  -->
    <form action="" method="post">
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Name_Car" value="<?=$Name_Car?>" required>
                <div class="underline"></div>
                <label>Enter Name Car</label>
            </div>
        </div>
        <div class="wrapper">
            <label style="color: blue;">Brand</label>
            <select class="form-select" aria-label="Default select example" name="Brand" required>>
                <option selected>Open this select menu</option>
                <?php foreach ($brand as $branded): ?>
                    <option value="<?=$branded->Name_Brand?>" <?=set_select('Brand',$branded->Name_Brand,$Brand==$branded->Name_Brand?TRUE:FALSE)?>><?=$branded->Name_Brand?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="wrapper">
            <label style="color: blue;">Type</label>
            <select class="form-select" aria-label="Default select example" name="Type" required>>
                <option selected>Open this select menu</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?=$type->Name_Type?>" <?=set_select('Type',$type->Name_Type,$Type==$type->Name_Type?TRUE:FALSE)?>><?=$type->Name_Type?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Model" value="<?=$Model?>" required>
                <div class="underline"></div>
                <label>Enter Model</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Body_Style" value="<?=$Body_Style?>" required>
                <div class="underline"></div>
                <label>Enter Body Style</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Engine" value="<?=$Engine?>" required>
                <div class="underline"></div>
                <label>Enter Engine</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="text" name="Energy" value="<?=$Energy?>" required>
                <div class="underline"></div>
                <label>Enter Energy</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="number" name="Cost" value="<?=$Cost?>" required>
                <div class="underline"></div>
                <label>Enter Cost ($)</label>
            </div>
        </div>
        <div class="wrapper">
            <div class="input-data">
                <input type="number" name="Stock" value="<?=$Stock?>" required>
                <div class="underline"></div>
                <label>Stock</label>
            </div>
        </div>
        <br>
        <div align="center">
            <button type="submit" class="btn btn-primary" name="submit" value="submit">SAVE</button>
            <a href="<?=site_url('car')?>" class="btn btn-danger" role="button">CANCEL</a>
        </div>
    </form>
</div>

</div>
</div>
</body>
</html>