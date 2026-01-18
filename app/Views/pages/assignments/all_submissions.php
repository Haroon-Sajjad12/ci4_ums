<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h3><?= esc($page_title) ?></h3>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if(!empty($submissions)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Assignment</th>
                    <th>Student</th>
                    <th>File</th>
                    <th>Submitted At</th>
                    <th>Status</th>
                    <th>Score</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($submissions as $sub): ?>
                <tr>
                    <td><?= esc($sub['assignment_title']) ?></td>
                    <td><?= esc($sub['student_name']) ?></td>
                    <td>
                        <?php if(!empty($sub['submission_file'])): ?>
                            <a href="<?= base_url('uploads/submissions/'.$sub['submission_file']) ?>" target="_blank">View</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= date('M d, Y H:i', strtotime($sub['created_at'])) ?></td>
                    <td><?= esc($sub['status'] ?? 'Pending') ?></td>
                    <td><?= esc($sub['score'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('assignments/submissions/delete/'.$sub['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        <form action="<?= base_url('assignments/submissions/mark/'.$sub['id']) ?>" method="post" style="display:inline-block;">
                            <input type="number" name="score" placeholder="Score" class="form-control form-control-sm mb-1" required min="0" max="100">
                            <select name="status" class="form-control form-control-sm mb-1" required>
                                <option value="">Select Status</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Mark</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No submissions yet.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
