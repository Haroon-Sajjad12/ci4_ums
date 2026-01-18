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
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th><th>Description</th><th>Priority</th><th>Status</th><th>Due Date</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tasks as $task): ?>
            <tr class="<?= $task['status']=='overdue' ? 'table-danger': ($task['status']=='completed' ? 'table-success':'') ?>">
                <td><?= esc($task['title']) ?></td>
                <td><?= esc($task['description']) ?></td>
                <td><?= ucfirst($task['priority']) ?></td>
                <td><?= ucfirst($task['status']) ?></td>
                <td><?= esc($task['due_date']) ?></td>
                <td>
                    <?php if($task['status'] != 'completed'): ?>
                        <a href="<?= base_url('task/mark_completed/'.$task['id']) ?>" class="btn btn-success btn-sm">Mark Completed</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No tasks assigned yet.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
