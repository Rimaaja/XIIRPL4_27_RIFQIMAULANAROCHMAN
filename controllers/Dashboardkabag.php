<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DashboardKabag extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        if ($this->session->userdata('role') !== 'kabag') {
            redirect('dashboard');
        }
    }

    public function index() {
        $data['title'] = "Dashboard Kabag";
        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/kabag', $data);
        $this->load->view('layout/footer');
    }
}
