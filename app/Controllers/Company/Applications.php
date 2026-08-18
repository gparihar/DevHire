<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;

class Applications extends BaseController
{
    private array $statuses = ['Pending', 'Reviewed', 'Accepted', 'Rejected'];

    public function index()
    {
        $applicationModel = new ApplicationModel();

        $applications = $applicationModel
            ->select('applications.*, jobs.title, users.name, users.email, students.resume')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('users', 'users.id = applications.student_id')
            ->join('students', 'students.user_id = users.id', 'left')
            ->where('jobs.user_id', session('id'))
            ->orderBy('applications.created_at', 'DESC')
            ->paginate(10);

        return view('company/applications/index', [
            'applications' => $applications,
            'pager' => $applicationModel->pager,
            'statuses' => $this->statuses,
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = $this->request->getPost('status');

        if (! in_array($status, $this->statuses, true)) {
            return redirect()->to('/company/applications')->with('error', 'Invalid application status.');
        }

        $applicationModel = new ApplicationModel();
        $application = $applicationModel
            ->select('applications.*')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->where('applications.id', $id)
            ->where('jobs.user_id', session('id'))
            ->first();

        if (! $application) {
            return redirect()->to('/company/applications')->with('error', 'Application not found.');
        }

        $applicationModel->update($id, [
            'status' => $status,
        ]);

        return redirect()->to('/company/applications')->with('success', 'Application status updated.');
    }
}
