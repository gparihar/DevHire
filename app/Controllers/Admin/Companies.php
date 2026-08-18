<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\UserModel;

class Companies extends BaseController
{
    public function index()
    {
        $companyModel = new CompanyModel();
        $search = trim((string) $this->request->getGet('search'));

        $companyModel->select('companies.*, users.name, users.email')
            ->join('users', 'users.id = companies.user_id')
            ->orderBy('companies.created_at', 'DESC');

        if ($search !== '') {
            $companyModel->groupStart()
                ->like('companies.company_name', $search)
                ->orLike('users.name', $search)
                ->orLike('users.email', $search)
                ->orLike('companies.industry', $search)
                ->groupEnd();
        }

        return view('admin/companies/index', [
            'companies' => $companyModel->paginate(10),
            'pager' => $companyModel->pager,
            'search' => $search,
        ]);
    }

    public function show(int $id)
    {
        $companyModel = new CompanyModel();
        $company = $companyModel->select('companies.*, users.name, users.email')
            ->join('users', 'users.id = companies.user_id')
            ->where('companies.id', $id)
            ->first();

        if (! $company) {
            return redirect()->to('/admin/companies')->with('error', 'Company not found.');
        }

        return view('admin/companies/show', [
            'company' => $company,
        ]);
    }

    public function updateStatus(int $id)
    {
        $allowedStatuses = ['Pending', 'Approved', 'Disabled'];
        $status = $this->request->getPost('status');

        if (! in_array($status, $allowedStatuses, true)) {
            return redirect()->to('/admin/companies/' . $id)->with('error', 'Invalid company status.');
        }

        $companyModel = new CompanyModel();
        $company = $companyModel->find($id);

        if (! $company) {
            return redirect()->to('/admin/companies')->with('error', 'Company not found.');
        }

        $companyModel->update($id, [
            'status' => $status,
        ]);

        return redirect()->to('/admin/companies/' . $id)->with('success', 'Company status updated to ' . $status . '.');
    }

    public function delete(int $id)
    {
        $companyModel = new CompanyModel();
        $company = $companyModel->find($id);

        if (! $company) {
            return redirect()->to('/admin/companies')->with('error', 'Company not found.');
        }

        $userModel = new UserModel();
        $userModel->delete($company['user_id']);

        return redirect()->to('/admin/companies')->with('success', 'Company deleted successfully.');
    }
}
