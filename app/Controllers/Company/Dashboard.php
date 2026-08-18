<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\CompanyModel;
use App\Models\JobModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $companyModel = new CompanyModel();
        $jobModel = new JobModel();
        $applicationModel = new ApplicationModel();

        $profile = $companyModel->where('user_id', session('id'))->first();

        $totalJobs = $jobModel->where('user_id', session('id'))->countAllResults();
        $activeJobs = $jobModel->where('user_id', session('id'))->where('status', 'Active')->countAllResults();

        $totalApplications = $applicationModel
            ->join('jobs', 'jobs.id = applications.job_id')
            ->where('jobs.user_id', session('id'))
            ->countAllResults();

        $recentJobs = $jobModel
            ->where('user_id', session('id'))
            ->orderBy('created_at', 'DESC')
            ->findAll(3);

        $recentApplications = $applicationModel
            ->select('applications.*, jobs.title, users.name')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('users', 'users.id = applications.student_id')
            ->where('jobs.user_id', session('id'))
            ->orderBy('applications.created_at', 'DESC')
            ->findAll(3);

        return view('company/dashboard', [
            'profile'            => $profile,
            'totalJobs'          => $totalJobs,
            'activeJobs'         => $activeJobs,
            'totalApplications'  => $totalApplications,
            'recentJobs'         => $recentJobs,
            'recentApplications' => $recentApplications,
        ]);
    }
}
