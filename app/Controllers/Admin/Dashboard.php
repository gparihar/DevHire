<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\CompanyModel;
use App\Models\JobModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $companyModel = new CompanyModel();
        $jobModel = new JobModel();
        $applicationModel = new ApplicationModel();

        $totalStudents = $userModel->where('role', 'student')->countAllResults();
        $totalCompanies = $companyModel->countAllResults();
        $totalJobs = $jobModel->countAllResults();
        $totalApplications = $applicationModel->countAllResults();

        $recentStudents = $userModel
            ->where('role', 'student')
            ->orderBy('created_at', 'DESC')
            ->findAll(4);

        $recentCompanies = $companyModel
            ->orderBy('created_at', 'DESC')
            ->findAll(4);

        $recentJobs = $jobModel
            ->select('jobs.*, companies.company_name')
            ->join('companies', 'companies.id = jobs.company_id')
            ->orderBy('jobs.created_at', 'DESC')
            ->findAll(4);

        $recentApplications = $applicationModel
            ->select('applications.*, jobs.title, users.name')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('users', 'users.id = applications.student_id')
            ->orderBy('applications.created_at', 'DESC')
            ->findAll(4);

        return view('admin/dashboard', [
            'totalStudents'      => $totalStudents,
            'totalCompanies'     => $totalCompanies,
            'totalJobs'          => $totalJobs,
            'totalApplications'  => $totalApplications,
            'recentStudents'     => $recentStudents,
            'recentCompanies'    => $recentCompanies,
            'recentJobs'         => $recentJobs,
            'recentApplications' => $recentApplications,
        ]);
    }
}

