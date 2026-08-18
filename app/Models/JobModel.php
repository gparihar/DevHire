<?php

namespace App\Models;

use CodeIgniter\Model;

class JobModel extends Model
{
    protected $table = 'jobs';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'company_id',
        'title',
        'location',
        'salary',
        'experience',
        'job_type',
        'category',
        'skills',
        'description',
        'vacancies',
        'deadline',
        'status',
    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
