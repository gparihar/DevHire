<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;

class Applications extends BaseController
{
    public function index()
    {
        $applicationModel = new ApplicationModel();

        $applications = $applicationModel
            ->select('applications.*, jobs.title, companies.company_name')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('applications.student_id', session('id'))
            ->orderBy('applications.created_at', 'DESC')
            ->paginate(10);

        return view('student/applications', [
            'applications' => $applications,
            'pager' => $applicationModel->pager,
        ]);
    }
}
