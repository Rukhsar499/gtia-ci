<?php

namespace App\Controllers;

use App\Models\LeadModel;

class LeadController extends BaseController
{
    public function submitForm()
    {
        $db = \Config\Database::connect();
        if ($db->connect()) {
            echo "DB Connected Successfully!";
        }

        $leadModel = new LeadModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'course' => $this->request->getPost('course'),
            'location' => $this->request->getPost('location'),
        ];

        $leadModel->insert($data);

        return redirect()->to('/thank-you')->with('message', 'Submitted Successfully');
    }
}
