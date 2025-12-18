<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index(): string
    {
        return view('about_us');
    }
}
