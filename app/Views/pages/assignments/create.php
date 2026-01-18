<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h3><?= $page_title ?></h3>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('assignments/store') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-2">
            <label>Assignment Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-2">
            <label>Assign To</label>
            <select name="assigned_to" class="form-control" required>
                <option value="">Select User</option>
                <?php foreach($users as $user): ?>
                    <option value="<?= $user['id'] ?>"><?= esc($user['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-2">
            <label>Assignment File (Word / PDF)</label>
            <input type="file" name="assignment_file" class="form-control" accept=".doc,.docx,.pdf" required>
        </div>

        <div class="mb-2">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Assign Assignment</button>
    </form>
</div>

<?= $this->endSection() ?>
