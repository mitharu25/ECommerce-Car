<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php', $values);
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>
<link href="<?php echo base_url('assets/css3/style2.css') ?>" rel="stylesheet">

<div class="image-container">
  <div class="text-overlay">
    <div class="layout">
    <div class="psukses">
    <p>THANK YOU SO MUCH</p>
    <p>WE WILL VERIFY YOUR ORDER</p>
    <p style="color:yellow;">Contact Us If Something Wrong</p>
    <br><br>
    <div class="d-grid gap-2 col-6 mx-auto">
        <a class="btn2 btn-primary btn-md" href="<?= site_url('dash/profil') ?>" role="button">Go To Profile</a>
        <a class="btn2 btn-primary btn-md" href="<?= base_url() ?>" role="button">Back To Home</a>
    </div>
    </div>
    </div>
  </div>
</div>

</div>
</div>
</body>
</html>