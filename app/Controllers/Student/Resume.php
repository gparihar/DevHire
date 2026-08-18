<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\StudentModel;

class Resume extends BaseController
{
    public function index()
    {
        $model = new StudentModel();

        $profile = $model->where('user_id', session('id'))->first();

        return view('student/resume', [
            'profile' => $profile
        ]);
    }
}
