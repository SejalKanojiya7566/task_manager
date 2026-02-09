<?php $this->load->view('layouts/header'); ?>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 p-0">
            <?php $this->load->view('layouts/sidebar'); ?>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10 p-4">

            <h3 class="mb-3">Dashboard</h3>

            <!-- Quote -->
            <div class="alert alert-info">
                <?= $quote; ?>
            </div>

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card shadow text-center">
                        <div class="card-body">
                            <h6>Completed</h6>
                            <h3><?= $completed; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow text-center">
                        <div class="card-body">
                            <h6>Pending</h6>
                            <h3><?= $pending; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow text-center">
                        <div class="card-body">
                            <h6>Progress</h6>
                            <h3><?= $progress; ?>%</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Task -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form method="post" action="<?= base_url('tasks/add'); ?>" class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="title" class="form-control" placeholder="New task" required>
                        </div>
                        <div class="col-md-4">
                            <select name="priority" class="form-control">
                                <option>High</option>
                                <option selected>Medium</option>
                                <option>Low</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">Add</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Task Table -->
            <div class="card shadow">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th width="200">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($tasks as $task): ?>
                            <tr>
                                <td><?= $task->title; ?></td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= $task->priority; ?>
                                    </span>
                                </td>
                                <td>
                                    <?= $task->status
                                        ? '<span class="badge bg-success">Done</span>'
                                        : '<span class="badge bg-warning">Pending</span>'; ?>
                                </td>
                                <td>
                                    <?php if(!$task->status): ?>
                                        <a href="<?= base_url('tasks/complete/'.$task->id); ?>"
                                           class="btn btn-success btn-sm">Complete</a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('tasks/delete/'.$task->id); ?>"
                                       class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>