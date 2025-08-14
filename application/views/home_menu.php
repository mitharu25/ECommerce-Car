<?php
$this->load->view('headnav/head');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<body>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <span class="fs-5 d-none d-sm-inline" style="right: -50px;"><img src="assets/image/speed.png" alt=""></span>
                    </a>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                        <li class="nav-item">
                            <a href="<?= base_url() ?>" class="nav-link align-middle px-0 text-light">
                                <i class="fs-4 bi-house"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/home.png" alt="">&nbsp;Home</p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('dash/profil') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/person.png" alt="">&nbsp;Profil</p>
                            </a>
                        </li>
                        <!--<li>
                            <a href="#submenu1" data-bs-toggle="collapse" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/cart.png" alt="">&nbsp; Cars</p>
                            </a>
                        </li>-->
                        <li>
                            <a href="#submenu1" data-bs-toggle="collapse" class="nav-link px-0 align-middle text-light" aria-expanded="false">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/cart.png" alt="">&nbsp; Cars</p>
                            </a>
                            <div class="dropdown dropend collapse" id="submenu1">
                                <button type="button" class="dropdown-toggle bg-dark text-light" data-bs-toggle="dropdown"><img src="assets/image/brand.png" alt="">&nbsp; Brand</button>
                                <ul class="dropdown-menu">
                                    <?php foreach ($values as $value): ?>
                                        <li><a href="<?=site_url('dash/car/'.$value['Name_Brand'])?>" class="dropdown-item bg-dark text-light"><?php echo $value['Name_Brand']; ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                                <!-- <ul class="collapse show nav flex-column ms-1 dropwdown-menu" id="submenu1" data-bs-parent="#menu">
                                <li class="w-100" data-bs-toggle="collapse">
                                    <a href="" class="nav-link px-0 dropdown-item" data-bs-toggle="collapse">
                                        <p class="d-none d-sm-inline text-light"><img src="assets/image/brand.png" alt=""> Brand</p>
                                    </a>
                                </li>
                            </ul> -->
                            </div>
                            <div class="dropdown dropend collapse" id="submenu1">
                                <button type="button" class="dropdown-toggle bg-dark text-light" data-bs-toggle="dropdown"> <img src="assets/image/car.png" alt=""> &nbsp; Type</button>
                                <ul class="dropdown-menu">
                                    <?php foreach ($values2 as $value2): ?>
                                        <li><a href="<?=site_url('dash/cartype/'.$value2['Name_Type'])?>" class="dropdown-item bg-dark text-light"><?php echo $value2['Name_Type']; ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="<?= site_url('dash/about') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/z.png" alt="">&nbsp; About</p>
                            </a>
                        </li>
                        <br>
                        <li>
                                <button type="button" class="dropdown-toggle bg-dark text-light" data-bs-toggle="dropdown"> <img src="assets/image/setting.png" alt=""> &nbsp; Setting</button>
                                <ul class="dropdown-menu">
                                    <li><a href="<?=site_url('member/edit/'.$this->session->userdata('Id'))?>" class="dropdown-item bg-dark text-light">Edit Profil</a></li>
                                    <li><a href="<?=site_url('member/changephoto')?>" class="dropdown-item bg-dark text-light">Change Photo</a></li>
                                    <li><a href="<?=site_url('member/changepass')?>" class="dropdown-item bg-dark text-light">Change Password</a></li>
                                    <li><a href="<?=site_url('login/logout')?>" class="dropdown-item bg-dark text-light">LOGOUT</a></li>
                                </ul>
                        </li>
                        <br>
                        <?php if ($this->session->userdata('Usertype') != 'Member') { ?>
                        <h5 style="color: #4169E1;">Data Information</h5>
                        <a href="#submenu2" data-bs-toggle="collapse" class="nav-link px-0 align-middle text-light" aria-expanded="false">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/file.png" alt="">&nbsp; Manage 🔽</p>
                            </a>
                            <div class="dropdown dropend collapse" id="submenu2">
                            <li>
                            <a href="<?= site_url('car') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="assets/image/manage.png" alt="">&nbsp; Manage Cars </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('brand') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="assets/image/brandd.png" alt="">&nbsp; Manage Brands </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('type') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="assets/image/car.png" alt="">&nbsp; Manage Type </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('order') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="assets/image/order.png" alt="">&nbsp; Manage Order </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('user') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="assets/image/manageuser.png">&nbsp; Manage Users </p>
                            </a>
                        </li>
                        </div>
                        <?php } ?>
                </div>
            </div>

            <!-- Carousel -->

            <div id="demo" class="carousel slide col py-3 container-fluid py-3" data-bs-ride="carousel">

                <!-- Indicators/dots -->
                <div class="carousel-indicators" style="margin-bottom: 221rem;">
                    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
                </div>

                <!-- The slideshow/carousel -->
                <div class="carousel-inner">
                    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <div class="carousel-item active">
                        <img src="<?= base_url('assets/image/page1.png'); ?>" class="d-block" style="width:1242px">
                    </div>
                    <div class="carousel-item">
                        <img src="<?= base_url('assets/image/pajero.jpg'); ?>" class="d-block" style="width:1242px; height:425px;">
                    </div>
                    <div class="carousel-item">
                        <img src="<?= base_url('assets/image/lambo.jpg'); ?>" class="d-block" style="width:1242px">
                    </div>
                </div>
                    
                <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 pt-4" style="min-height: 400px;">
                    <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                        <img class="position-absolute img-fluid w-100 h-100" src="<?= base_url('assets/image/lamb.jpg'); ?>" style="object-fit: cover;" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-primary text-uppercase"></h6>
                    <h1 class="mb-4"><span class="text-primary">Buy a car here right now</span> </h1>
                    <p class="mb-4"><b>Get a very special experience from a sophisticated machine and always remember safety number 1 love your life while driving.</b></p>
                    <img src="<?= base_url('assets/image/safet.jpg'); ?>" style="object-fit: cover; width:590px;" alt="">
                </div>
            </div>
        </div>
    </div>

                <!-- Left and right controls/icons -->
                <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 pt-4" style="min-height: 400px;">
                    <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                        <img class="position-absolute img-fluid w-100 h-100" src="<?= base_url('assets/image/ban.jpg'); ?>" style="object-fit: cover;" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-primary text-uppercase"></h6>
                    <h1 class="mb-4"><span>The Best Choice</span> </h1>
                    <p class="mb-4">Trusted by everyone who buys, the best class of all time and very well maintained automotive needs.</p>
                    <div class="row g-4 mb-3 pb-3">
                        <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                            <div class="d-flex">
                                <div class="ps-3">
                                    <h6><b>Worthy</b></h6>
                                    <span>According to taste let alone a variety of cars</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                            <div class="d-flex">
                                <div class="ps-3">
                                    <h6><b>Maintenance</b></h6>
                                    <span>Well maintained and always clean in all directions</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                            <div class="d-flex">
                                <div class="ps-3">
                                    <h6><b>Available worldwide</b></h6>
                                    <span>Wherever we help</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

            </div>
            <!-- Carousel wrapper -->
            

        </div>
    </div>
</body>

</html>


<!--<div class="col py-3">
                <img src="assets/image/page1.png" alt="" width="100%">-->