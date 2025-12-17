<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Pengguna extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'kabag'])) {
            show_error("Anda tidak punya akses ke halaman ini", 403, "Forbidden");
        }
        $this->load->model("Pengguna_model");
    }
    public function index() {
        $data["pengguna"] = $this->Pengguna_model->get_all();
        $data["title"]    = "Manajemen Pengguna";
        $this->load->view("layout/header", $data);
        $this->load->view("pengguna/index", $data);
        $this->load->view("layout/footer");
    }
    public function create() {
        $data = [
            "name"     => $this->input->post("name"),
            "email"    => $this->input->post("email"),
            "password" => $this->input->post("password"),
            "role"     => $this->input->post("role")
        ];
        $this->Pengguna_model->insert($data);
        $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan.');
        redirect("pengguna");
    }
    public function update() {
        $id = $this->input->post("id");
        $data = [
            "name"  => $this->input->post("name"),
            "email" => $this->input->post("email"),
            "role"  => $this->input->post("role")
        ];
        if ($this->input->post("password")) {
            $data["password"] = password_hash($this->input->post("password"), PASSWORD_BCRYPT);
        }
        $this->Pengguna_model->update($id, $data);
        $this->session->set_flashdata('success', 'Pengguna berhasil diperbarui.');
        redirect("pengguna");
    }
    public function delete($id) {
        $this->Pengguna_model->delete($id);
        $this->session->set_flashdata('success', 'Pengguna berhasil dihapus.');
        redirect("pengguna");
    }
}
