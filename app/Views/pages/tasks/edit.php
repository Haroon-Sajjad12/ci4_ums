<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h3>Edit Task</h3>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('task/edit/'.$task['id']) ?>" method="post">
        <div class="mb-2">
            <input type="text" name="title" class="form-control" value="<?= $task['title'] ?>" required>
        </div>
        <div class="mb-2">
            <textarea name="description" class="form-control" required><?= $task['description'] ?></textarea>
        </div>
        <div class="mb-2">
            <select name="assigned_to" class="form-control" required>
                <option value="">Select User</option>
                <?php foreach($users as $user): ?>
                    <option value="<?= $user['id'] ?>" <?= $task['assigned_to'] == $user['id'] ? 'selected' : '' ?>>
                        <?= $user['name'] ?> (<?= $user['email'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-2">
            <input type="date" name="due_date" class="form-control" value="<?= $task['due_date'] ?>" required>
        </div>
        <div class="mb-2">
            <select name="priority" class="form-control">
                <option value="low" <?= $task['priority']=='low'?'selected':'' ?>>Low</option>
                <option value="medium" <?= $task['priority']=='medium'?'selected':'' ?>>Medium</option>
                <option value="high" <?= $task['priority']=='high'?'selected':'' ?>>High</option>
            </select>
        </div>
        <div class="mb-2">
            <select name="status" class="form-control">
                <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Completed</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Task</button>
    </form>
</div>

<?= $this->endSection() ?>
