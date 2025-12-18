<?php

namespace App\Controllers;

class Centres extends BaseController
{
    public function index(): string
    {
        return view('centres');
    }
}
