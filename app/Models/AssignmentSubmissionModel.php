<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentSubmissionModel extends Model
{
    protected $table      = 'assignment_submissions';
    protected $primaryKey = 'id';

    // Columns that can be inserted/updated
    protected $allowedFields = [
        'student_id',
        'assignment_id',
        'submission_file',
        'score',
        'status',
        'created_at',
        'updated_at'
    ];

    // Enable automatic timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
