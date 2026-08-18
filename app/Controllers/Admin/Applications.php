<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;

class Applications extends BaseController
{
    private array $statuses = ['Pending', 'Reviewed', 'Accepted', 'Rejected'];

    public function index()
    {
        $applicationModel = new ApplicationModel();
        $status = $this->request->getGet('status');

        $applicationModel->select('applications.*, jobs.title, companies.company_name, users.name, users.email')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('companies', 'companies.id = jobs.company_id')
            ->join('users', 'users.id = applications.student_id')
            ->orderBy('applications.created_at', 'DESC');

        if (in_array($status, $this->statuses, true)) {
            $applicationModel->where('applications.status', $status);
        }

        return view('admin/applications/index', [
            'applications' => $applicationModel->paginate(10),
            'pager' => $applicationModel->pager,
            'status' => $status,
            'statuses' => $this->statuses,
        ]);
    }
}
