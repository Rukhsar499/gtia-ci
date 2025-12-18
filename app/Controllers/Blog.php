<?php

namespace App\Controllers;
use App\Models\Blogmanagement;


class Blog extends BaseController
{
    public function __construct()
    {
        ini_set('max_execution_time', -1);
        date_default_timezone_set("Asia/Kolkata");
    }

    public function index()
    {
     $model = new Blogmanagement();
        // echo "Model Connected";
       

        $data = [];
        $data['blogs'] = $model->getBlogList('ACTIVE');
        // echo "hello";
        // die();

        return view('blog', $data);
    }

    public function details($slug)
    {
        $model = new Blogmanagement();
       
        $slug = strtolower($slug);

        $data['blogs_details'] = $model->getBlogDetailsByURLName($slug, 'ACTIVE');
        $data['blogs'] = $model->getBlogList('ACTIVE');
       

        return view('blog_detail', $data);
    }
}
