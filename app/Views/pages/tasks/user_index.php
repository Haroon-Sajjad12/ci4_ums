<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>My Tasks</h3>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if(!empty($tasks)): ?>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tasks as $task): ?>
            <tr class="<?= $task['status']=='overdue' ? 'table-danger' : ($task['status']=='completed' ? 'table-success':'') ?>">
                <form action="<?= base_url('task/update_user_task/'.$task['id']) ?>" method="post">
                    <td>
                        <input type="text" name="title" class="form-control" value="<?= esc($task['title']) ?>" <?= $task['status']=='completed' ? 'readonly' : '' ?> required>
                    </td>
                    <td>
                        <textarea name="description" class="form-control" <?= $task['status']=='completed' ? 'readonly' : '' ?> required><?= esc($task['description']) ?></textarea>
                    </td>
                    <td>
                        <select name="priority" class="form-select" <?= $task['status']=='completed' ? 'disabled' : '' ?>>
                            <option value="low" <?= $task['priority']=='low'?'selected':'' ?>>Low</option>
                            <option value="medium" <?= $task['priority']=='medium'?'selected':'' ?>>Medium</option>
                            <option value="high" <?= $task['priority']=='high'?'selected':'' ?>>High</option>
                        </select>
                    </td>
                    <td><?= ucfirst($task['status']) ?></td>
                    <td><?= esc($task['due_date']) ?></td>
                    <td>
                        <?php if($task['status'] != 'completed'): ?>
                            <button type="submit" class="btn btn-primary btn-sm mb-1">Save</button>
                            <a href="<?= base_url('task/mark_completed/'.$task['id']) ?>" class="btn btn-success btn-sm mb-1">Mark Completed</a>
                        <?php else: ?>
                            <span class="text-success">Completed</span>
                        <?php endif; ?>
                    </td>
                </form>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No tasks assigned yet.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
