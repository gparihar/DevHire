<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Models\CompanyModel;

class Profile extends BaseController
{
    public function index()
    {
        $companyModel = new CompanyModel();

        return view('company/profile', [
            'profile' => $companyModel->where('user_id', session('id'))->first(),
            'validation' => session('validation'),
        ]);
    }

    public function save()
    {
        $rules = [
            'company_name' => 'required|min_length[2]|max_length[150]',
            'website' => 'permit_empty|valid_url_strict|max_length[150]',
            'industry' => 'permit_empty|max_length[100]',
            'location' => 'permit_empty|max_length[150]',
            'description' => 'permit_empty|max_length[5000]',
            'logo' => 'permit_empty|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png,image/webp]|max_size[logo,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $companyModel = new CompanyModel();
        $existing = $companyModel->where('user_id', session('id'))->first();

        $data = [
            'user_id' => session('id'),
            'company_name' => $this->request->getPost('company_name'),
            'website' => $this->request->getPost('website'),
            'industry' => $this->request->getPost('industry'),
            'location' => $this->request->getPost('location'),
            'description' => $this->request->getPost('description'),
        ];

        if (! $existing) {
            $data['status'] = 'Pending';
        }

        $logo = $this->request->getFile('logo');

        if ($logo && $logo->isValid() && ! $logo->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/company_logos';

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $newName = $logo->getRandomName();
            $logo->move($uploadPath, $newName);
            $data['logo'] = 'uploads/company_logos/' . $newName;
        }

        if ($existing) {
            $companyModel->update($existing['id'], $data);
        } else {
            $companyModel->insert($data);
        }

        return redirect()->to('/company/profile')->with('success', 'Company profile saved successfully.');
    }
}
