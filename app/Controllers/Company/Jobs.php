<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\JobModel;

class Jobs extends BaseController
{
    private array $jobTypes = ['Full Time', 'Part Time', 'Internship', 'Remote'];
    private array $statuses = ['Active', 'Closed'];

    public function index()
    {
        $jobModel = new JobModel();
        $search = trim((string) $this->request->getGet('search'));
        $status = $this->request->getGet('status');

        $jobModel->where('user_id', session('id'))
            ->orderBy('created_at', 'DESC');

        if ($search !== '') {
            $jobModel->like('title', $search);
        }

        if (in_array($status, $this->statuses, true)) {
            $jobModel->where('status', $status);
        }

        return view('company/jobs/index', [
            'jobs' => $jobModel->paginate(10),
            'pager' => $jobModel->pager,
            'search' => $search,
            'status' => $status,
            'statuses' => $this->statuses,
        ]);
    }

    public function create()
    {
        $company = $this->currentCompany();

        if (! $company) {
            return redirect()->to('/company/profile')
                ->with('error', 'Please complete your company profile before posting jobs.');
        }

        if (($company['status'] ?? '') !== 'Approved') {
            return redirect()->to('/company/dashboard')
                ->with('error', 'Your company profile must be approved before you can post jobs.');
        }

        return view('company/jobs/create', [
            'validation' => session('validation'),
            'jobTypes' => $this->jobTypes,
            'statuses' => $this->statuses,
        ]);
    }

    public function store()
    {
        $company = $this->currentCompany();

        if (! $company) {
            return redirect()->to('/company/profile')
                ->with('error', 'Please complete your company profile before posting jobs.');
        }

        if (($company['status'] ?? '') !== 'Approved') {
            return redirect()->to('/company/dashboard')
                ->with('error', 'Your company profile must be approved before you can post jobs.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $jobModel = new JobModel();
        $jobModel->insert($this->jobData($company['id']));

        return redirect()->to('/company/jobs')->with('success', 'Job posted successfully.');
    }

    public function edit(int $id)
    {
        $job = $this->findOwnJob($id);

        if (! $job) {
            return redirect()->to('/company/jobs')->with('error', 'Job not found.');
        }

        return view('company/jobs/edit', [
            'job' => $job,
            'validation' => session('validation'),
            'jobTypes' => $this->jobTypes,
            'statuses' => $this->statuses,
        ]);
    }

    public function update(int $id)
    {
        $job = $this->findOwnJob($id);

        if (! $job) {
            return redirect()->to('/company/jobs')->with('error', 'Job not found.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $jobModel = new JobModel();
        $jobModel->update($id, $this->jobData((int) $job['company_id']));

        return redirect()->to('/company/jobs')->with('success', 'Job updated successfully.');
    }

    public function delete(int $id)
    {
        $job = $this->findOwnJob($id);

        if (! $job) {
            return redirect()->to('/company/jobs')->with('error', 'Job not found.');
        }

        $jobModel = new JobModel();
        $jobModel->delete($id);

        return redirect()->to('/company/jobs')->with('success', 'Job deleted successfully.');
    }

    private function currentCompany(): ?array
    {
        $companyModel = new CompanyModel();

        return $companyModel->where('user_id', session('id'))->first();
    }

    private function findOwnJob(int $id): ?array
    {
        $jobModel = new JobModel();

        return $jobModel->where('id', $id)
            ->where('user_id', session('id'))
            ->first();
    }

    private function rules(): array
    {
        return [
            'title' => 'required|min_length[3]|max_length[150]',
            'location' => 'required|min_length[2]|max_length[150]',
            'salary' => 'required|max_length[100]',
            'experience' => 'required|max_length[100]',
            'job_type' => 'required|in_list[' . implode(',', $this->jobTypes) . ']',
            'category' => 'required|min_length[2]|max_length[100]',
            'skills' => 'required|min_length[2]',
            'description' => 'required|min_length[10]',
            'vacancies' => 'required|is_natural_no_zero',
            'deadline' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[' . implode(',', $this->statuses) . ']',
        ];
    }

    private function jobData(int $companyId): array
    {
        return [
            'user_id' => session('id'),
            'company_id' => $companyId,
            'title' => $this->request->getPost('title'),
            'location' => $this->request->getPost('location'),
            'salary' => $this->request->getPost('salary'),
            'experience' => $this->request->getPost('experience'),
            'job_type' => $this->request->getPost('job_type'),
            'category' => $this->request->getPost('category'),
            'skills' => $this->request->getPost('skills'),
            'description' => $this->request->getPost('description'),
            'vacancies' => $this->request->getPost('vacancies'),
            'deadline' => $this->request->getPost('deadline'),
            'status' => $this->request->getPost('status'),
        ];
    }
}
