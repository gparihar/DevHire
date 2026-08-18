<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\JobModel;
use App\Models\StudentModel;

class Jobs extends BaseController
{
    public function index()
    {
        $jobModel = new JobModel();
        $search = trim((string) $this->request->getGet('search'));
        $location = trim((string) $this->request->getGet('location'));
        $jobType = trim((string) $this->request->getGet('job_type'));

        $jobModel->select('jobs.*, companies.company_name')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('jobs.status', 'Active')
            ->where('companies.status', 'Approved')
            ->orderBy('jobs.created_at', 'DESC');

        if ($search !== '') {
            $jobModel->like('jobs.title', $search);
        }

        if ($location !== '') {
            $jobModel->like('jobs.location', $location);
        }

        if ($jobType !== '') {
            $jobModel->where('jobs.job_type', $jobType);
        }

        return view('student/jobs', [
            'jobs' => $jobModel->paginate(10),
            'pager' => $jobModel->pager,
            'search' => $search,
            'location' => $location,
            'jobType' => $jobType,
            'jobTypes' => ['Full Time', 'Part Time', 'Internship', 'Remote'],
        ]);
    }

    public function show(int $id)
    {
        $job = $this->findActiveJob($id);

        if (! $job) {
            return redirect()->to('/student/jobs')->with('error', 'Job not found.');
        }

        $applicationModel = new ApplicationModel();
        $application = $applicationModel->where('job_id', $id)
            ->where('student_id', session('id'))
            ->first();

        $studentModel = new StudentModel();
        $studentProfile = $studentModel->where('user_id', session('id'))->first();

        return view('student/job_details', [
            'job' => $job,
            'application' => $application,
            'studentProfile' => $studentProfile,
        ]);
    }

    public function apply(int $id)
    {
        $job = $this->findActiveJob($id);

        if (! $job) {
            return redirect()->to('/student/jobs')->with('error', 'Job not found.');
        }

        if (! empty($job['deadline']) && $job['deadline'] < date('Y-m-d')) {
            return redirect()->to('/student/jobs/' . $id)
                ->with('error', 'The deadline for this job application has passed.');
        }

        $studentModel = new StudentModel();
        $studentProfile = $studentModel->where('user_id', session('id'))->first();

        if (empty($studentProfile['resume'])) {
            return redirect()->to('/student/profile')
                ->with('error', 'Please upload your resume before applying.');
        }

        $applicationModel = new ApplicationModel();
        $existing = $applicationModel->where('job_id', $id)
            ->where('student_id', session('id'))
            ->first();

        if ($existing) {
            return redirect()->to('/student/jobs/' . $id)
                ->with('error', 'You have already applied for this job.');
        }

        $applicationModel->insert([
            'job_id' => $id,
            'student_id' => session('id'),
            'status' => 'Pending',
        ]);

        return redirect()->to('/student/jobs/' . $id)
            ->with('success', 'Application submitted successfully.');
    }

    private function findActiveJob(int $id): ?array
    {
        $jobModel = new JobModel();

        return $jobModel->select('jobs.*, companies.company_name, companies.website, companies.industry, companies.description AS company_description, companies.logo')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('jobs.id', $id)
            ->where('jobs.status', 'Active')
            ->where('companies.status', 'Approved')
            ->first();
    }
}
