<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class FormsController extends ResourceController
{
    public function submitCounsellings()
    {
        // Get form input values
        $data = [
            "entry_date"        => null,
            "candidate_name"    => $this->request->getVar("candidate_name"),
            "candidate_number"  => $this->request->getVar("candidate_number"),
            "alternative_number"=> "",
            "email_id"          => $this->request->getVar("email_id"),
            "qualification"     => "",
            "course"            => $this->request->getVar("course"),
            "location"          => $this->request->getVar("locationid_1"),
            "postal_code"       => $this->request->getVar("postal_code"),
            "query"             => "",
            "source"            => "Website",
            "enquiry_type"      => "Counselling",
            "institution"       => "",
            "entry_by"          => "0",
            "udf1"              => "",
            "udf2"              => "",
            "udf3"              => "",
            "udf4"              => "",
            "udf5"              => "",
        ];
         log_message('error', 'Form Data: ' . json_encode($data));
            // echo "data";
        // API KEY from .env
        $apiKey = getenv('GTIA_API_KEY');

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->post(
                'https://api.gtiaindia.org/api/v1/submit_data',
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'X-Api-Key'    => $apiKey,
                    ],
                    'body' => json_encode($data),
                    'verify' => false
                ]
            );
            //echo "response";

            return $this->respond([
                "status" => "success",
                "message" => "Form submitted successfully!",
                "api_response" => $response->getBody()
            ]);

             

        } catch (\Throwable $e) {

            return $this->respond([
                "status" => "error",
                "message" => "API request failed!",
                "details" => $e->getMessage()
            ], 500);
        }
        
    }
}
