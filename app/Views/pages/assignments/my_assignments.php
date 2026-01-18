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

    <?php if(!empty($assignments)): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>File</th>
                    <th>Due Date</th>
                    <th>Submit</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($assignments as $assignment): ?>
                    <tr>
                        <td><?= esc($assignment['title']) ?></td>
                        <td><?= esc($assignment['description']) ?></td>
                        <td>
                            <?php if(!empty($assignment['assignment_file'])): ?>
                                <a href="<?= base_url('uploads/assignments/'.$assignment['assignment_file']) ?>" target="_blank">Download</a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td><?= esc($assignment['due_date']) ?></td>
                        <td>
                            <form action="<?= base_url('my-assignments/submit/'.$assignment['id']) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="file" name="submission_file" class="form-control mb-1" required>
                                <button class="btn btn-success btn-sm" type="submit">Submit</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No assignments assigned to you yet.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
