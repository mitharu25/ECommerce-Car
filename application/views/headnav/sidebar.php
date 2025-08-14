<body>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <span class="fs-5 d-none d-sm-inline" style="right: -50px;"><img src="<?php echo base_url('assets/image/speed.png'); ?>" alt=""></span>
                    </a>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                        <li class="nav-item">
                            <a href="<?= base_url() ?>" class="nav-link align-middle px-0 text-light">
                                <i class="fs-4 bi-house"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="<?php echo base_url('assets/image/home.png'); ?>" alt="">&nbsp;Home</p>
                            </a>
                        </li>
                        <li>
                        <a href="<?= site_url('dash/profil') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="<?php echo base_url('assets/image/person.png'); ?>" alt="">&nbsp;Profil</p>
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
                                <p class="ms-1 d-none d-sm-inline"><img src="<?php echo base_url('assets/image/cart.png'); ?>" alt="">&nbsp; Cars</p>
                            </a>
                            <div class="dropdown dropend collapse" id="submenu1">
                                <button type="button" class="dropdown-toggle bg-dark text-light" data-bs-toggle="dropdown"><img src="<?php echo base_url('assets/image/brand.png'); ?>" alt="">&nbsp; Brand</button>
                                <ul class="dropdown-menu">
                                    <?php
                                        foreach ($values as $value): 
                                    ?>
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
                                <button type="button" class="dropdown-toggle bg-dark text-light" data-bs-toggle="dropdown"> <img src="<?php echo base_url('assets/image/car.png'); ?>" alt=""> &nbsp; Type</button>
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
                                <p class="ms-1 d-none d-sm-inline"><img src="<?php echo base_url('assets/image/z.png'); ?>" alt="">&nbsp; About</p>
                            </a>
                        </li>
                        <br>
                        <li>
                                <button type="button" class="dropdown-toggle bg-dark text-light" data-bs-toggle="dropdown"> <img src="<?php echo base_url('assets/image/setting.png'); ?>" alt=""> &nbsp; Setting</button>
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
                                <p class="ms-1 d-none d-sm-inline"><img src="<?php echo base_url('assets/image/file.png'); ?>" alt="">&nbsp; Manage 🔽</p>
                            </a>
                            <div class="dropdown dropend collapse" id="submenu2">
                            <li>
                            <a href="<?= site_url('car') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"><img src="<?php echo base_url('assets/image/manage.png'); ?>" alt="">&nbsp; Manage Cars </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('brand') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="<?php echo base_url('assets/image/brandd.png'); ?>" alt="">&nbsp; Manage Brands </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('type') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="<?php echo base_url('assets/image/car.png'); ?>" alt="">&nbsp; Manage Type </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('order') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="<?php echo base_url('assets/image/order.png'); ?>" alt="">&nbsp; Manage Order </p>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('user') ?>" class="nav-link px-0 align-middle text-light">
                                <i class="fs-4 bi-speedometer2"></i>
                                <p class="ms-1 d-none d-sm-inline"> <img src="<?php echo base_url('assets/image/manageuser.png'); ?>">&nbsp; Manage Users </p>
                            </a>
                        </li>
                        </div>
                        <?php } ?>
                </div>
            </div>