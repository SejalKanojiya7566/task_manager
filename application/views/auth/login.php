<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="container" style="max-width:400px;">
    <div class="card shadow mt-5">
        <div class="card-body">
            <h4 class="text-center mb-3">Login</h4>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth/login'); ?>">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-3">
                <a href="<?= base_url('auth/register'); ?>">Create new account</a>
            </p>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>