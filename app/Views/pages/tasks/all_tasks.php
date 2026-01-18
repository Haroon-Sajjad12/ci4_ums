<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>All Tasks</h3>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Filters -->
    <form method="get" class="mb-3 d-flex gap-2">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="pending" <?= isset($_GET['status']) && $_GET['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="completed" <?= isset($_GET['status']) && $_GET['status']=='completed'?'selected':'' ?>>Completed</option>
            <option value="overdue" <?= isset($_GET['status']) && $_GET['status']=='overdue'?'selected':'' ?>>Overdue</option>
        </select>

        <select name="priority" class="form-select" onchange="this.form.submit()">
            <option value="">All Priority</option>
            <option value="low" <?= isset($_GET['priority']) && $_GET['priority']=='low'?'selected':'' ?>>Low</option>
            <option value="medium" <?= isset($_GET['priority']) && $_GET['priority']=='medium'?'selected':'' ?>>Medium</option>
            <option value="high" <?= isset($_GET['priority']) && $_GET['priority']=='high'?'selected':'' ?>>High</option>
        </select>

        <select name="assigned_to" class="form-select" onchange="this.form.submit()">
            <option value="">All Users</option>
            <?php foreach($users as $user): ?>
                <option value="<?= $user['id'] ?>" <?= isset($_GET['assigned_to']) && $_GET['assigned_to']==$user['id']?'selected':'' ?>>
                    <?= esc($user['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if (!empty($tasks)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Assigned To</th>
                    <th>Created By</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <?php
                        $rowClass = '';
                        if ($task['status'] == 'overdue') {
                            $rowClass = 'table-danger';
                        } elseif ($task['status'] == 'completed') {
                            $rowClass = 'table-success';
                        }
                        $assigned_user = array_filter($users, fn($u) => $u['id']==$task['assigned_to']);
                        $assigned_user = $assigned_user ? array_values($assigned_user)[0]['name'] : 'N/A';
                        $created_user = array_filter($users, fn($u) => $u['id']==$task['created_by']);
                        $created_user = $created_user ? array_values($created_user)[0]['name'] : 'N/A';
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><?= esc($task['title']) ?></td>
                        <td><?= esc($task['description']) ?></td>
                        <td><?= esc($assigned_user) ?></td>
                        <td><?= esc($created_user) ?></td>
                        <td><?= esc($task['due_date']) ?></td>
                        <td><?= esc(ucfirst($task['priority'])) ?></td>
                        <td><?= esc(ucfirst($task['status'])) ?></td>
                        <td>
                            <?php if ($task['status'] != 'completed'): ?>
                                <a href="<?= base_url('task/mark_completed/'.$task['id']) ?>" class="btn btn-success btn-sm">Mark Completed</a>
                            <?php else: ?>
                                <span class="text-success">Completed</span>
                            <?php endif; ?>
                            <a href="<?= base_url('task/edit/'.$task['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('task/delete/'.$task['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No tasks found.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
