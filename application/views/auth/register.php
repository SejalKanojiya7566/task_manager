<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="container" style="max-width:450px;">
    <div class="card shadow mt-5">
        <div class="card-body">
            <h4 class="text-center mb-3">Register</h4>

            <form method="post" action="<?= base_url('auth/register'); ?>">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-success w-100">Register</button>
            </form>

            <p class="text-center mt-3">
                <a href="<?= base_url('auth'); ?>">Already have an account?</a>
            </p>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>