<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($page_title) ? $page_title.' | ' : "" ?><?= env('system_name') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<?php $session = \Config\Services::session(); ?>

<?php
// For non-admin users, fetch pending/overdue tasks count
$taskCount = 0;
if($session->get('login_type') != 1){
    $taskModel = new \App\Models\TaskModel();
    $userTasks = $taskModel->getUserTasks($session->get('login_id'));
    $taskCount = count(array_filter($userTasks, function($t){
        return $t['status'] == 'pending' || $t['status'] == 'overdue';
    }));
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Brand -->
        <a class="navbar-brand" href="<?= base_url() ?>"><?= env('short_name') ?></a>

        <!-- Centered nav -->
        <ul class="navbar-nav d-flex flex-row mx-auto">
            <li class="nav-item mx-2">
                <a class="nav-link <?= isset($page_title) && $page_title=='Dashboard'?'active':'' ?>" href="<?= base_url() ?>">Home</a>
            </li>
            <?php if($session->get('login_type') == 1): ?>
                <li class="nav-item mx-2">
                    <a class="nav-link <?= isset($page_title) && $page_title=='Users'?'active':'' ?>" href="<?= base_url('Main/users') ?>">Users</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link <?= isset($page_title) && $page_title=='All Tasks'?'active':'' ?>" href="<?= base_url('task/allTasks') ?>">Tasks</a>
                </li>
            <?php else: ?>
                <li class="nav-item mx-2">
                    <a class="nav-link <?= isset($page_title) && $page_title=='My Tasks'?'active':'' ?>" href="<?= base_url('task/myTasks') ?>">My Tasks</a>
                </li>

                <!-- Task Notification -->
                <li class="nav-item mx-2 dropdown">
                    <a class="nav-link position-relative" href="<?= base_url('task/myTasks') ?>">
                        <i class="fas fa-bell"></i>
                        <?php if($taskCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= $taskCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endif; ?>
            <?php if(session()->login_type == 2): ?>
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('my-assignments') ?>">Assignments</a>
    </li>
<?php endif; ?>

        </ul>

        <!-- User dropdown -->
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <?= $session->get('login_name') ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= base_url('update_user') ?>">Update User</a></li>
                <li><a class="dropdown-item" href="<?= base_url('logout') ?>">Logout</a></li>
            </ul>
        </div>

    </div>
</nav>

<div class="container pt-5">
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
