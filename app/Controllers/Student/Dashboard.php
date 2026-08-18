<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\JobModel;
use App\Models\StudentModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (! session()->get('loggedIn')) {
            return redirect()->to('/login');
        }

        $studentModel = new StudentModel();
        $jobModel = new JobModel();
        $applicationModel = new ApplicationModel();

        $profile = $studentModel->where('user_id', session('id'))->first();

        $activeJobs = $jobModel->join('companies', 'companies.id = jobs.company_id')
            ->where('jobs.status', 'Active')
            ->where('companies.status', 'Approved')
            ->countAllResults();

        $myApplications = $applicationModel->where('student_id', session('id'))->countAllResults();

        $recentJobs = $jobModel
            ->select('jobs.*, companies.company_name')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('jobs.status', 'Active')
            ->where('companies.status', 'Approved')
            ->orderBy('jobs.created_at', 'DESC')
            ->findAll(3);

        $recentApplications = $applicationModel
            ->select('applications.*, jobs.title, companies.company_name')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('applications.student_id', session('id'))
            ->orderBy('applications.created_at', 'DESC')
            ->findAll(3);

        return view('student/dashboard', [
            'profile'            => $profile,
            'activeJobs'         => $activeJobs,
            'myApplications'     => $myApplications,
            'recentJobs'         => $recentJobs,
            'recentApplications' => $recentApplications,
        ]);
    }
}