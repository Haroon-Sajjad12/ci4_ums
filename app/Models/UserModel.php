<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'name',
        'email',
        'password',
        'status',
        'type',
        'recovery_question',
        'recovery_answer',
        'last_login',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /* =====================================================
       DASHBOARD METHODS
    ===================================================== */

    // 🆕 New users registered today
    public function getNewUsersToday($excludeId = null)
    {
        $builder = $this->builder();
        $builder->where('DATE(created_at) = CURDATE()'); // Use MySQL CURDATE()

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults();
    }

    // 📅 New users registered in last 7 days
    public function getNewUsersThisWeek($excludeId = null)
    {
        $builder = $this->builder();
        $builder->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')));

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults();
    }

    // 🕒 Users active in last 24 hours
    public function getActiveUsersLast24Hours($excludeId = null)
    {
        $builder = $this->builder();
        $builder->where('last_login >=', date('Y-m-d H:i:s', strtotime('-24 hours')));

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults();
    }

    /* =====================================================
       COMMON METHODS
    ===================================================== */

    public function getTotalUsers($excludeId = null)
    {
        $builder = $this->builder();

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults();
    }

    public function getActiveUsers($excludeId = null)
    {
        $builder = $this->builder();
        $builder->where('status', 1);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults();
    }

    public function getBannedUsers($excludeId = null)
    {
        $builder = $this->builder();
        $builder->where('status', 2);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults();
    }

    public function getInactiveUsers($excludeId = null)
{
    $builder = $this->where('status', 0); // status = 0 means inactive
    if ($excludeId) {
        $builder->where('id !=', $excludeId);
    }
    return $builder->countAllResults();
}

}
