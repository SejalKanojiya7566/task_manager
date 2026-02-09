<?php
$image = $this->session->userdata('image');
?>

<div class="sidebar p-4 text-white">

    <!-- Profile -->
    <div class="text-center mb-4">
        <img src="<?= base_url($image ? 'uploads/profiles/'.$image : 'assets/images/users/default.png'); ?>"
             class="rounded-circle mb-2 profile-img">

        <h6 class="mb-0">
            <?= $this->session->userdata('username'); ?>
        </h6>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu list-unstyled">

        <li>
            <a href="<?= base_url('tasks'); ?>">
                <i class="bi bi-list-task"></i>
                <span>Tasks</span>
            </a>
        </li>

        <li>
            <a href="<?= base_url('profile'); ?>">
                <i class="bi bi-person-circle"></i>
                <span>Edit Profile</span>
            </a>
        </li>

        <li>
            <a href="<?= base_url('auth/logout'); ?>" class="logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</div>