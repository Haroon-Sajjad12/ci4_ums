<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AssignmentSubmissionModel;

class Main extends BaseController
{
    protected $request;
    protected $session;
    protected $auth_model;
    protected $data = [];

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new UserModel();
        $this->data = ['session' => $this->session];
    }

    // Dashboard
    public function index()
    {
        $this->data['page_title'] = "Dashboard";
        $login_id = $this->session->login_id ?? null;

        if ($this->session->login_type == 1) {
            // Admin: full dashboard
            $this->data['total_users'] = $this->auth_model->getTotalUsers($login_id);
            $this->data['active_users'] = $this->auth_model->getActiveUsers($login_id);
            $this->data['banned_users'] = $this->auth_model->getBannedUsers($login_id);
            $this->data['inactive_users'] = $this->auth_model->getInactiveUsers($login_id);
            $this->data['new_users_today'] = $this->auth_model->getNewUsersToday($login_id);
            $this->data['new_users_this_week'] = $this->auth_model->getNewUsersThisWeek($login_id);
            $this->data['active_users_last_24h'] = $this->auth_model->getActiveUsersLast24Hours($login_id);

            // Pie chart data
            $this->data['pie_chart'] = [
                'active' => $this->data['active_users'],
                'banned' => $this->data['banned_users']
            ];

            // Bar chart data (new users last 7 days)
            $bar_labels = [];
            $bar_data = [];
            for ($i = 6; $i >= 0; $i--) {
                $day = date('Y-m-d', strtotime("-$i days"));
                $bar_labels[] = date('M d', strtotime($day));
                $bar_data[] = $this->auth_model->where('DATE(created_at)', $day)->countAllResults();
            }
            $this->data['bar_labels'] = $bar_labels;
            $this->data['bar_data'] = $bar_data;

            // Recent users
            $this->data['recent_users'] = $this->auth_model->orderBy('created_at', 'DESC')
                                                         ->limit(5)
                                                         ->findAll();
        } else {
            // Regular user: personal dashboard only
            $this->data['user'] = $this->auth_model->where('id', $login_id)->first();
        }

        // Logged-in user role
        $this->data['role'] = ($this->session->login_type == 1) ? 'Admin' : 'User';

        return view('pages/home', $this->data);
    }

    // Users list (admin only)
    public function users()
    {
        if ($this->session->login_type != 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->data['page_title'] = "Users";
        $this->data['page'] = $this->request->getVar('page') ?? 1;
        $this->data['perPage'] = 10;

        $this->auth_model->resetQuery();
        $this->data['total'] = $this->auth_model->where("id != '{$this->session->login_id}'")->countAllResults();

        $this->auth_model->resetQuery();
        $this->data['users'] = $this->auth_model->where("id != '{$this->session->login_id}'")
                                               ->paginate($this->data['perPage']);
        $this->data['total_res'] = is_array($this->data['users']) ? count($this->data['users']) : 0;
        $this->data['pager'] = $this->auth_model->pager;

        return view('pages/users/list', $this->data);
    }

    // Edit user (admin only)
    public function user_edit($id = '')
    {
        if ($this->session->login_type != 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (empty($id)) {
            return redirect()->to('Main/users');
        }

        if ($this->request->getMethod() === 'post') {
            extract($this->request->getPost());

            if ($password !== $cpassword) {
                $this->session->setFlashdata('error', "Password does not match.");
            } else {
                $udata = [
                    'name'   => $name,
                    'email'  => $email,
                    'type'   => $type,
                    'status' => $status,
                ];

                if (!empty($password)) {
                    $udata['password'] = password_hash($password, PASSWORD_DEFAULT);
                }

                $this->auth_model->resetQuery();
                if ($this->auth_model->where('id', $id)->set($udata)->update()) {
                    $this->session->setFlashdata('success', "User Details updated successfully.");
                    return redirect()->to('Main/user_edit/' . $id);
                } else {
                    $this->session->setFlashdata('error', "User Details failed to update.");
                }
            }
        }

        $this->data['page_title'] = "Users";
        $this->auth_model->resetQuery();
        $this->data['user'] = $this->auth_model->where('id', $id)->first();

        return view('pages/users/edit', $this->data);
    }

    // Delete user (admin only)
    public function user_delete($id = '')
    {
        if ($this->session->login_type != 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (empty($id)) {
            $this->session->setFlashdata('main_error', "User deletion failed.");
            return redirect()->to('Main/users');
        }

        $this->auth_model->resetQuery();
        if ($this->auth_model->where('id', $id)->delete()) {
            $this->session->setFlashdata('main_success', "User has been deleted successfully.");
        } else {
            $this->session->setFlashdata('main_error', "User deletion failed.");
        }

        return redirect()->to('Main/users');
    }

    public function export_users_csv()
{
    // Only admin can export
    if ($this->session->login_type != 1) {
        return redirect()->to(base_url());
    }

   $users = $this->auth_model->where('id !=', $this->session->login_id)->findAll();


    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="users.csv"');

    $output = fopen('php://output', 'w');

    // Column headings
    fputcsv($output, ['Name', 'Email', 'Status', 'Registered At']);

    foreach ($users as $user) {
        fputcsv($output, [
            $user['name'],
            $user['email'],
            $user['status'] == 1 ? 'Active' : 'Banned',
               isset($user['created_at']) ? date('M d, Y H:i', strtotime($user['created_at'])) : ''
        ]);
    }

    fclose($output);
    exit();
}

// =========================
// Admin: Show create assignment form
// =========================
public function create_assignment()
{
    // Admin only
    if ($this->session->login_type != 1) {
        return redirect()->back();
    }

    $userModel = new \App\Models\UserModel();
    $data['users'] = $userModel->where('type', 2)->findAll(); // Get all regular users
    $data['page_title'] = "Assign Assignment";

    return view('pages/assignments/create', $data);
}

// =========================
// Admin: Store new assignment
// =========================
public function store_assignment()
{
    // Admin only
    if ($this->session->login_type != 1) {
        return redirect()->back();
    }

    $assignmentModel = new \App\Models\AssignmentModel();
    $file = $this->request->getFile('assignment_file');

    if ($file && $file->isValid()) {
        $newName = $file->getRandomName();
        $file->move('uploads/assignments', $newName);
    } else {
        $this->session->setFlashdata('error', 'Assignment file upload failed.');
        return redirect()->back();
    }

    $assignmentModel->insert([
        'title' => $this->request->getPost('title'),
        'description' => $this->request->getPost('description'),
        'assignment_file' => $newName,
        'assigned_to' => $this->request->getPost('assigned_to'),
        'created_by' => $this->session->login_id,
        'due_date' => $this->request->getPost('due_date'),
    ]);

    $this->session->setFlashdata('success', 'Assignment created successfully.');
    return redirect()->to(base_url('assignments/create'));
}

// =========================
// User: List my assignments
// =========================
public function my_assignments()
{
    // User only
    if ($this->session->login_type != 2) {
        return redirect()->back();
    }

    $assignmentModel = new \App\Models\AssignmentModel();
    $data['assignments'] = $assignmentModel
        ->where('assigned_to', $this->session->login_id)
        ->findAll();

    $data['page_title'] = "My Assignments";
    return view('pages/assignments/my_assignments', $data);
}

// =========================
// User: Submit assignment
// =========================

public function submit_assignment($assignment_id)
{
    if ($this->session->login_type != 2) {
        return redirect()->back();
    }

    $file = $this->request->getFile('submission_file');

    if (!$file || !$file->isValid()) {
        $this->session->setFlashdata('error', 'No file selected or upload failed.');
        return redirect()->back();
    }

    // Move file to public/uploads/submissions
    $newName = $file->getRandomName();
    $file->move(FCPATH . 'uploads/submissions', $newName);

    // Insert into DB using correct column names
    $submissionModel = new \App\Models\AssignmentSubmissionModel();
    $submissionModel->insert([
        'assignment_id'   => $assignment_id,
        'student_id'      => $this->session->login_id,  // <- correct column
        'submission_file' => $newName,
        'status'          => 'Pending'
    ]);

    $this->session->setFlashdata('success', 'Assignment submitted successfully.');
    return redirect()->back();
}


// Show all submissions for admin
public function all_submissions()
{
    if ($this->session->login_type != 1) {
        return redirect()->back();
    }

    $submissionModel = new \App\Models\AssignmentSubmissionModel();

$submissions = $submissionModel
    ->select('assignment_submissions.*, assignments.title as assignment_title, users.name as student_name')
    ->join('assignments', 'assignments.id = assignment_submissions.assignment_id')
    ->join('users', 'users.id = assignment_submissions.student_id') // student_id matches your table
    ->orderBy('assignment_submissions.created_at', 'DESC')
    ->findAll();


    $data['page_title'] = "All Submitted Assignments";
    $data['submissions'] = $submissions;

    return view('pages/assignments/all_submissions', $data);
}




// Delete submission
public function delete_submission($submission_id)
{
    // Only admin
    if ($this->session->login_type != 1) {
        return redirect()->back();
    }

    $submissionModel = new \App\Models\AssignmentSubmissionModel();
    $submission = $submissionModel->find($submission_id);

    if ($submission) {
        // Remove file from uploads
        $filePath = WRITEPATH . '../public/uploads/submissions/' . $submission['submission_file'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete record from database
        $submissionModel->delete($submission_id);

        $this->session->setFlashdata('success', 'Submission deleted successfully.');
    } else {
        $this->session->setFlashdata('error', 'Submission not found.');
    }

    return redirect()->back();
}


// Mark or grade submission
public function mark_submission($submission_id)
{
    // Only admin
    if ($this->session->login_type != 1) {
        return redirect()->back();
    }

    $score  = $this->request->getPost('score');   // numeric score
    $status = $this->request->getPost('status');  // e.g., 'Approved', 'Rejected'

    // Validate inputs
    if ($score === null || $status === null) {
        $this->session->setFlashdata('error', 'Please enter both score and status.');
        return redirect()->back();
    }

    $submissionModel = new \App\Models\AssignmentSubmissionModel();

    $updated = $submissionModel->update($submission_id, [
        'score'  => $score,
        'status' => $status
    ]);

    if ($updated) {
        $this->session->setFlashdata('success', 'Submission marked successfully.');
    } else {
        $this->session->setFlashdata('error', 'Failed to mark submission.');
    }

    return redirect()->back();
}




}
