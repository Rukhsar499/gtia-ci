<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class CourseController extends Controller
{
    public function getCoursesJson()
    {
        $apiKey = "eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9_eyJpc3MiOiJodHRwczovL2FwaTIudHV0b3BpYS5pbi9hcGkvZ2VuZXJhdGUtdG9rZW4iLCJpYXQiOjE3MDA1NjQwNTMsImV4cCI6";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.gtiaindia.org/api/v1/get_courses',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['X-Api-Key: ' . $apiKey],
        ]);
        $response = curl_exec($curl);
        curl_close($curl);

        return $this->response->setJSON(json_decode($response, true)['data'] ?? []);
    }
}
