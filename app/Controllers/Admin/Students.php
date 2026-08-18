<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use App\Models\UserModel;

class Students extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $search = trim((string) $this->request->getGet('search'));

        $userModel->select('users.*, students.phone, students.skills')
            ->join('students', 'students.user_id = users.id', 'left')
            ->where('users.role', 'student')
            ->orderBy('users.created_at', 'DESC');

        if ($search !== '') {
            $userModel->groupStart()
                ->like('users.name', $search)
                ->orLike('users.email', $search)
                ->groupEnd();
        }

        return view('admin/students/index', [
            'students' => $userModel->paginate(10),
            'pager' => $userModel->pager,
            'search' => $search,
        ]);
    }

    public function show(int $id)
    {
        $userModel = new UserModel();
        $student = $userModel->select('users.*, students.phone, students.address, students.skills, students.bio, students.resume')
            ->join('students', 'students.user_id = users.id', 'left')
            ->where('users.id', $id)
            ->where('users.role', 'student')
            ->first();

        if (! $student) {
            return redirect()->to('/admin/students')->with('error', 'Student not found.');
        }

        return view('admin/students/show', [
            'student' => $student,
        ]);
    }

    public function delete(int $id)
    {
        $userModel = new UserModel();
        $student = $userModel->where('id', $id)->where('role', 'student')->first();

        if (! $student) {
            return redirect()->to('/admin/students')->with('error', 'Student not found.');
        }

        $studentModel = new StudentModel();
        $studentModel->where('user_id', $id)->delete();
        $userModel->delete($id);

        return redirect()->to('/admin/students')->with('success', 'Student deleted successfully.');
    }
}
