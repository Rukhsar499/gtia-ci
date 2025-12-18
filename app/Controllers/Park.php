<?php

namespace App\Controllers;

class Park extends BaseController
{
    public function index(): string
    {
        return view('park-street');
    }
}
