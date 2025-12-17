<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class DashboardAdmin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if ($this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }
    }
    public function index() {
        $data['title'] = "Dashboard Admin";
        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/admin', $data);
        $this->load->view('layout/footer');
    }
}
