<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h3><?= $page_title ?></h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Assigned To</th>
                <th>File</th>
                <th>Due Date</th>
                <th>Actions</th> <!-- New column for the button -->
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($assignments)): ?>
                <?php
                    $userModel = new \App\Models\UserModel();
                    $allUsers = $userModel->findAll();
                ?>
                <?php foreach($assignments as $assignment): ?>
                    <tr>
                        <td><?= esc($assignment['title']) ?></td>
                        <td><?= esc($assignment['description']) ?></td>
                        <td>
                            <?php 
                                $assigned = array_filter($allUsers, fn($u) => $u['id'] == $assignment['assigned_to']);
                                $assigned = $assigned ? array_values($assigned)[0]['name'] : 'N/A';
                                echo esc($assigned);
                            ?>
                        </td>
                        <td>
                            <?php if(!empty($assignment['assignment_file'])): ?>
                                <a href="<?= base_url('uploads/assignments/'.$assignment['assignment_file']) ?>" target="_blank">Download</a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td><?= esc($assignment['due_date']) ?></td>
                        <td>
                            <!-- ✅ Button inside the row -->
                            <a href="<?= base_url('assignments/submissions/'.$assignment['id']) ?>" class="btn btn-primary btn-sm">
                                View Submissions
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No assignments created</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
