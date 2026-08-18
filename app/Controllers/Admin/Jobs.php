<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JobModel;

class Jobs extends BaseController
{
    public function index()
    {
        $jobModel = new JobModel();

        $jobs = $jobModel->select('jobs.*, companies.company_name')
            ->join('companies', 'companies.id = jobs.company_id')
            ->orderBy('jobs.created_at', 'DESC')
            ->paginate(10);

        return view('admin/jobs/index', [
            'jobs' => $jobs,
            'pager' => $jobModel->pager,
        ]);
    }

    public function delete(int $id)
    {
        $jobModel = new JobModel();
        $job = $jobModel->find($id);

        if (! $job) {
            return redirect()->to('/admin/jobs')->with('error', 'Job not found.');
        }

        $jobModel->delete($id);

        return redirect()->to('/admin/jobs')->with('success', 'Job deleted successfully.');
    }
}
