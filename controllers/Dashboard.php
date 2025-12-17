<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();

        if(!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model("Kerjasama_model");
        $this->load->model("Mitra_model");
        $this->load->database();
    }
    public function index() {
        $role = strtolower($this->session->userdata('role'));
        $data["totalKerjasama"] = $this->db->count_all("kerjasama");
        $data["totalMitra"]     = $this->db->count_all("mitra");
        $data["notifQuery"] = $this->db->query("
            SELECT k.*, m.nama_mitra 
            FROM kerjasama k 
            JOIN mitra m ON k.mitra_id = m.mitra_id
            WHERE k.tanggal_selesai BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
            ORDER BY k.tanggal_selesai ASC
        ")->result();
        $data["title"] = "Dashboard";
        if ($role === 'admin') {
            $this->load->view('layout/header', $data);
            $this->load->view('dashboard/admin', $data);
            $this->load->view('layout/footer');
        } elseif ($role === 'staff') {
            $this->load->view('dashboard/staff', $data);
            $this->load->view('layout/footer');
        } elseif ($role === 'kabag') {
            $this->load->view('dashboard/kabag', $data);
            $this->load->view('layout/footer');
        } else {
            show_error("Anda tidak punya akses ke halaman ini", 403, "Forbidden");
        }
    }
}
