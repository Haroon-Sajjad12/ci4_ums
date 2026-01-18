<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">

    <?php if($session->login_type == 1): ?>
        <!-- ================= Admin Dashboard ================= -->
        <!-- Dashboard Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Users</h5>
                        <p class="card-text"><?= $total_users ?? 0 ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Active Users</h5>
                        <p class="card-text"><?= $active_users ?? 0 ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-secondary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Inactive Users</h5>
                        <p class="card-text"><?= $inactive_users ?? 0 ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Banned Users</h5>
                        <p class="card-text"><?= $banned_users ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">New Users Today</h5>
                        <p class="card-text"><?= $new_users_today ?? 0 ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">New Users This Week</h5>
                        <p class="card-text"><?= $new_users_this_week ?? 0 ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-dark mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Active Users Last 24 Hours</h5>
                        <p class="card-text"><?= $active_users_last_24h ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                        <h5 class="card-title mb-0 me-3">Quick Actions:</h5>
                        <a href="<?= base_url('Main/users') ?>" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Add User
                        </a>
                        <a href="<?= base_url('Main/users') ?>" class="btn btn-warning">
                            <i class="fas fa-user-lock"></i> Ban/Unban User
                        </a>
                        <a href="<?= base_url('update_user') ?>" class="btn btn-secondary">
                            <i class="fas fa-key"></i> Reset Password
                        </a>
                        <a href="<?= base_url('task/create') ?>" class="btn btn-primary">
                            <i class="fas fa-tasks"></i> Assign Task
                        </a>
                        <a href="<?= base_url('assignments/create') ?>" class="btn btn-success">
    Assign Assignment
</a>
<a href="<?= base_url('admin/submissions') ?>" class="btn btn-info">
    View Submitted Assignments
</a>


                    </div>
                </div>
            </div>
        </div>   
        
        

        <!-- Charts Section -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Active vs Banned Users</h5>
                        <canvas id="pieChart" style="height:250px;"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New Users Last 7 Days</h5>
                        <canvas id="barChart" style="height:250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <a href="<?= base_url('Main/export_users_csv') ?>" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
            <a href="<?= base_url('Main/export_users_pdf') ?>" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>

        <!-- Recent Users Table -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Recent Users</h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Registered At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_users as $user): ?>
                                <tr>
                                    <td><?= esc($user['name']) ?></td>
                                    <td><?= esc($user['email']) ?></td>
                                    <td>
                                        <?= $user['status'] == 1 ? '<span class="text-success">Active</span>' : '<span class="text-danger">Banned</span>' ?>
                                    </td>
                                    <td><?= date('M d, Y H:i', strtotime($user['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ================= Regular User Dashboard ================= -->
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title">Welcome, <?= esc($session->login_name) ?>!</h4>
                <p class="card-text"><strong>Status:</strong> <?= $role ?? 'User' ?></p>
                <p class="card-text">
                    <strong>Last Login:</strong> 
                    <?= isset($session->last_login) ? date('M d, Y H:i', strtotime($session->last_login)) : date('M d, Y H:i') ?>
                </p>
                <a href="<?= base_url('update_user') ?>" class="btn btn-primary">
                    <i class="fas fa-user-edit"></i> Update Profile
                </a>
            </div>
        </div>

        

        <!-- User Assigned Tasks -->
        <div class="card mb-4">
            <div class="card-body">
                

                <?php if (!empty($tasks)): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><?= esc($task['title']) ?></td>
                                    <td><?= esc($task['description']) ?></td>
                                    <td><?= esc($task['due_date']) ?></td>
                                    <td><?= esc(ucfirst($task['status'])) ?></td>
                                    <td>
                                        <?php if ($task['status'] != 'completed'): ?>
                                            <a href="<?= base_url('task/mark_completed/'.$task['id']) ?>" class="btn btn-success btn-sm">Mark Completed</a>
                                        <?php else: ?>
                                            <span class="text-success">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                  
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if($session->login_type == 1): ?>
const pieCtx = document.getElementById('pieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Active', 'Banned'],
        datasets: [{
            data: [<?= $active_users ?? 0 ?>, <?= $banned_users ?? 0 ?>],
            backgroundColor: ['#28a745', '#dc3545']
        }]
    },
    options: { responsive: true }
});

const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($bar_labels ?? []) ?>,
        datasets: [{
            label: 'New Users',
            data: <?= json_encode($bar_data ?? []) ?>,
            backgroundColor: '#007bff'
        }]
    },
    options: { responsive:true, scales: { y: { beginAtZero:true } } }
});
<?php endif; ?>
</script>

<?= $this->endSection() ?>
