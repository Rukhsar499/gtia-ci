<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class LocationController extends Controller
{
    public function getLocationByPincode()
    {
       

        $pincode = $this->request->getGet('pincode');

        if (!$pincode) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Pincode missing'
            ]);
        }

        $client = \Config\Services::curlrequest();

        $response = $client->get(
            'https://api.gtiaindia.org/api/v1/get_location_by_pincode',
            [
                'query' => ['pincode' => $pincode],
                'headers' => [
                    'X-Api-Key' => 'eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9_eyJpc3MiOiJodHRwczovL2FwaTIudHV0b3BpYS5pbi9hcGkvZ2VuZXJhdGUtdG9rZW4iLCJpYXQiOjE3MDA1NjQwNTMsImV4cCI6'
                ]
            ]

        );


        return $this->response->setJSON([
            'status' => 'success',
            'data' => json_decode($response->getBody())
        ]);
    }
}

