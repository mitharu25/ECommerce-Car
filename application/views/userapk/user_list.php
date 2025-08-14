<?php
$this->load->view('headnav/head.php');
$this->load->view('headnav/sidebar.php');
?>
<?php defined('BASEPATH') or exit('No Direct Script Access Allowed'); ?>

<body>

    <div class="col py-3 container-fluid py-3">
        <h2 style="font-family: serif;">USER LIST</h2>
        <hr>
        <?= $this->session->flashdata('msg'); ?>
        <div class="d-grid gap-2">
            <a href="<?= site_url('user/add') ?>" class="btn btn-info" role="button"><b>Add new user</b></a>
        </div>
        <p></p>
        <table class="table table-bordered table-striped table-info">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Fullname</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Country</th>
                    <th>Address</th>
                    <th>Username</th>
                    <th>Usertype</th>
                    <th>Photo</th>
                    <th colspan="3">Action</th>
                </tr>
            </thead>
            <?php $i = 1; foreach ($users as $user) { ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $user->Fullname ?></td>
                    <td><?= $user->Phone ?></td>
                    <td><?= $user->Email ?></td>
                    <td><?= $user->Country ?></td>
                    <td><?= $user->Address ?></td>
                    <td><?= $user->Username ?></td>
                    <td><?= $user->Usertype ?></td>
                    <td><img src="<?=base_url('uploads/user/'.$user->Photo)?>" width="50" height="50"?></td>
                    <td align="center"><a href="<?=site_url('user/edit/'.$user->Id_User)?>" class="btn btn-outline-primary" role="button">Edit</a></td>
                    <td align="center"><a href="<?=site_url('user/resetpass/'.$user->Id_User)?>" onclick="return confirm('Are you sure?')" class="btn btn-outline-warning" role="button">Reset Password</a></td>
                    <td align="center"><a href="<?=site_url('user/delete/'.$user->Id_User)?>" class="btn btn-outline-danger" role="button" onclick="return confirm('Are you sure?')">Delete</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    </div>
    </div>
</body>

</html>