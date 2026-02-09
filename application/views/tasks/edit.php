<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="container" style="max-width:500px;">
    <div class="card shadow">
        <div class="card-body">
            <h4>Edit Task</h4>

            <form method="post">
                <div class="mb-3">
                    <label>Task</label>
                    <input type="text" name="title"
                           value="<?= $task->title; ?>"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Priority</label>
                    <select name="priority" class="form-control">
                        <option <?= $task->priority=='High'?'selected':''; ?>>High</option>
                        <option <?= $task->priority=='Medium'?'selected':''; ?>>Medium</option>
                        <option <?= $task->priority=='Low'?'selected':''; ?>>Low</option>
                    </select>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="<?= base_url('tasks'); ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>