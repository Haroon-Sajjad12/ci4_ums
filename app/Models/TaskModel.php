<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title','description','assigned_to','created_by','status','priority','due_date','created_at','updated_at'];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    // Tasks for a user
    public function getUserTasks($user_id)
    {
        $tasks = $this->where('assigned_to', $user_id)
                      ->orderBy('due_date', 'ASC')
                      ->findAll();

        foreach ($tasks as &$task) {
            if ($task['status'] != 'completed' && $task['due_date'] && $task['due_date'] < date('Y-m-d')) {
                $task['status'] = 'overdue';
            }
        }

        return $tasks;
    }

    // Tasks for admin with filters
    public function getTasks($filters = [])
    {
        $builder = $this;

        if (isset($filters['status'])) $builder = $builder->where('status', $filters['status']);
        if (isset($filters['assigned_to'])) $builder = $builder->where('assigned_to', $filters['assigned_to']);
        if (isset($filters['priority'])) $builder = $builder->where('priority', $filters['priority']);

        $tasks = $builder->orderBy('due_date','ASC')->findAll();

        foreach ($tasks as &$task) {
            if ($task['status'] != 'completed' && $task['due_date'] && $task['due_date'] < date('Y-m-d')) {
                $task['status'] = 'overdue';
            }
        }

        return $tasks;
    }

    public function updateTask($id, $data)
{
    return $this->update($id, $data);
}
}
