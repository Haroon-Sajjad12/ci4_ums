<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\UserModel;

class Task extends BaseController
{
    protected $taskModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
        $this->userModel = new UserModel();
        $this->session = session();
    }

    // Admin: Assign task form
    public function create()
    {
        if($this->session->get('login_type') != 1) return redirect()->to(base_url());

        $data['users'] = $this->userModel->findAll();
        $data['page_title'] = 'Assign Task';
        return view('pages/tasks/create', $data);
    }

    // Admin: Store task
    public function store()
    {
        if($this->session->get('login_type') != 1) return redirect()->to(base_url());

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'created_by' => $this->session->get('login_id'),
            'status' => 'pending',
            'priority' => $this->request->getPost('priority') ?? 'medium',
            'due_date' => $this->request->getPost('due_date'),
        ];

        $this->taskModel->insert($data);

        return redirect()->to(base_url('task/create'))->with('success','Task assigned successfully.');
    }

    // User: My tasks
    public function myTasks()
    {
        $login_id = $this->session->get('login_id');
        $tasks = $this->taskModel->getUserTasks($login_id);

        $data['tasks'] = $tasks;
        $data['page_title'] = 'My Tasks';
        return view('pages/tasks/my_tasks', $data);
    }

    // Admin: All tasks
    public function allTasks()
    {
        if($this->session->get('login_type') != 1) return redirect()->to(base_url());

        $filters = [];
        if($this->request->getGet('status')) $filters['status'] = $this->request->getGet('status');
        if($this->request->getGet('assigned_to')) $filters['assigned_to'] = $this->request->getGet('assigned_to');
        if($this->request->getGet('priority')) $filters['priority'] = $this->request->getGet('priority');

        $data['tasks'] = $this->taskModel->getTasks($filters);
        $data['users'] = $this->userModel->findAll();
        $data['page_title'] = 'All Tasks';

        return view('pages/tasks/all_tasks', $data);
    }

    // Admin: Edit task
    public function edit($id)
    {
        if($this->session->get('login_type') != 1) return redirect()->to(base_url());

        $task = $this->taskModel->find($id);
        if(!$task) return redirect()->to(base_url('task/allTasks'))->with('error','Task not found.');

        if($this->request->getMethod() === 'post') {
            $data = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'assigned_to' => $this->request->getPost('assigned_to'),
                'priority' => $this->request->getPost('priority') ?? 'medium',
                'status' => $this->request->getPost('status'),
                'due_date' => $this->request->getPost('due_date'),
            ];
            $this->taskModel->update($id, $data);
            return redirect()->to(base_url('task/allTasks'))->with('success','Task updated successfully.');
        }

        $data['task'] = $task;
        $data['users'] = $this->userModel->findAll();
        $data['page_title'] = 'Edit Task';

        return view('pages/tasks/edit', $data);
    }

    // Admin: Delete task
    public function delete($id)
    {
        if($this->session->get('login_type') != 1) return redirect()->to(base_url());

        $this->taskModel->delete($id);
        return redirect()->to(base_url('task/allTasks'))->with('success','Task deleted successfully.');
    }

    // User: Mark completed
    public function mark_completed($id)
    {
        $login_id = $this->session->get('login_id');
        $task = $this->taskModel->where('id',$id)->where('assigned_to',$login_id)->first();
        if(!$task) return redirect()->to(base_url('task/myTasks'))->with('error','Task not found.');

        $this->taskModel->update($id,['status'=>'completed']);
        return redirect()->to(base_url('task/myTasks'))->with('success','Task marked as completed.');
    }
}
