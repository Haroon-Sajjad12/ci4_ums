<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Assign Task</h3>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('task/store') ?>">
        <div class="mb-3">
            <input type="text" name="title" placeholder="Task Title" class="form-control" required>
        </div>
        <div class="mb-3">
            <textarea name="description" placeholder="Description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <select name="assigned_to" class="form-control" required>
                <option value="">Select User</option>
                <?php foreach($users as $user): ?>
                    <option value="<?= $user['id'] ?>"><?= esc($user['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <select name="priority" class="form-control">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>
        <div class="mb-3">
            <input type="date" name="due_date" class="form-control" required>
        </div>
        <button class="btn btn-primary">Assign Task</button>
    </form>
</div>

<?= $this->endSection() ?>
