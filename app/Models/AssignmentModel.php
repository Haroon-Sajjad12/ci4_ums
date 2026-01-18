<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentModel extends Model
{
    protected $table = 'assignments';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'description',
        'assignment_file',
        'assigned_to',
        'created_by',
        'due_date'
    ];
}
