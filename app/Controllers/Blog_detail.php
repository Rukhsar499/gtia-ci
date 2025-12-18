<?php
defined('BASEPATH') OR exit('No direct script access allowed');
ini_set('max_execution_time', -1);
date_default_timezone_set("Asia/Kolkata");
class Blog_detail extends CI_Controller {

	function __construct()
	{
		parent::__construct();

	}

	public function index()
	{		

		// $this->load->model('Departmentmanagement');
		// $data['department_list'] = $this->Departmentmanagement->getDepartmentList('ACTIVE');
		$data = [];
		return view('blog_detail', $data);
	}

}
