<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\StudentModel;

class Profile extends BaseController
{
    public function index()
    {
        if (!session()->get('loggedIn')) {
            return redirect()->to('/login');
        }

        $model = new StudentModel();

        $profile = $model->where('user_id', session('id'))->first();

        return view('student/profile', [
            'profile' => $profile
        ]);
    }

    public function save()
    {
        $rules = [
            'resume' => [
                'label'  => 'Resume',
                'rules'  => 'permit_empty|max_size[resume,2048]|ext_in[resume,pdf]|mime_in[resume,application/pdf]',
                'errors' => [
                    'max_size' => 'Resume file size must not exceed 2MB.',
                    'ext_in'   => 'Only PDF files (.pdf) are allowed for resume upload.',
                    'mime_in'  => 'Only valid PDF files are allowed for resume upload.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', $this->validator->getError('resume') ?: 'Invalid resume file uploaded.');
        }

        $model = new StudentModel();

        $data = [
            'user_id' => session('id'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'skills'  => $this->request->getPost('skills'),
            'bio'     => $this->request->getPost('bio'),
        ];

        // Resume Upload
        $resume = $this->request->getFile('resume');

        if ($resume && $resume->isValid() && ! $resume->hasMoved()) {
            $newName = $resume->getRandomName();

            $resume->move(FCPATH . 'uploads/resumes', $newName);

            $data['resume'] = 'uploads/resumes/' . $newName;
        }

        $existing = $model->where('user_id', session('id'))->first();

        if ($existing) {
            $model->update($existing['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/student/profile');
    }
}