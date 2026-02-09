<?php $this->load->view('layouts/header'); ?>

<div class="container mt-5">
    <h4>Update Profile Picture</h4>

    <form method="post" action="<?= base_url('profile/upload'); ?>" enctype="multipart/form-data">
        <input type="file" name="image" class="form-control mb-3" required>
        <button class="btn btn-primary">Upload</button>
    </form>
</div>

<?php $this->load->view('layouts/footer'); ?>