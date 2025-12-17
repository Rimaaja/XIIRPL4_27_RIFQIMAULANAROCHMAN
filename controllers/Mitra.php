<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mitra extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model("Mitra_model");
    }
    public function index() {
        $data["mitra"] = $this->Mitra_model->get_all();
        $data["title"] = "Daftar Mitra";

        $this->load->view("layout/header", $data);
        $this->load->view("mitra/index", $data);
        $this->load->view("layout/footer");
    }
    public function create() {
        $data = [
            "nama_mitra" => $this->input->post("nama_mitra"),
            "alamat"     => $this->input->post("alamat"),
            "kontak"     => $this->input->post("kontak"),
            "email"      => $this->input->post("email")
        ];
        if ($this->Mitra_model->insert($data)) {
            $this->session->set_flashdata("success", "Mitra berhasil ditambahkan!");
        } else {
            $this->session->set_flashdata("error", "Gagal menambahkan mitra.");
        }
        redirect("mitra");
    }
    public function update() {
        $id = $this->input->post("id");
        $data = [
            "nama_mitra" => $this->input->post("nama_mitra"),
            "alamat"     => $this->input->post("alamat"),
            "kontak"     => $this->input->post("kontak"),
            "email"      => $this->input->post("email")
        ];
        if ($this->Mitra_model->update($id, $data)) {
            $this->session->set_flashdata("success", "Mitra berhasil diperbarui!");
        } else {
            $this->session->set_flashdata("error", "Gagal memperbarui mitra.");
        }
        redirect("mitra");
    }
    public function delete($id) {
        if ($this->Mitra_model->delete($id)) {
            $this->session->set_flashdata("success", "Mitra berhasil dihapus!");
        } else {
            $this->session->set_flashdata("error", "Gagal menghapus mitra.");
        }
        redirect("mitra");
    }
    public function import() {
        $this->load->library('upload');
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'xlsx|xls';
        $config['max_size']      = 2048;
        $config['file_name']     = time() . "_mitra";
        $this->upload->initialize($config);
        if (!$this->upload->do_upload('file_excel')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('mitra');
        } else {
            $file = $this->upload->data('full_path');
            require_once FCPATH . 'vendor/autoload.php';
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $sheetData   = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            $rownum = 0;
            foreach ($sheetData as $row) {
                $rownum++;
                if ($rownum == 1) continue;
                $data = [
                    'nama_mitra' => $row['A'],
                    'alamat'     => $row['B'],
                    'kontak'     => $row['C'],
                    'email'      => $row['D'],
                ];
                if (!empty($data['nama_mitra'])) {
                    $this->Mitra_model->insert($data);
                }
            }
            unlink($file);
            $this->session->set_flashdata('success', 'Data mitra berhasil diimport!');
            redirect('mitra');
        }
    }
}
