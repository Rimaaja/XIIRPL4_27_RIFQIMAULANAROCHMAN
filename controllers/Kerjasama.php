<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Kerjasama extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Kerjasama_model');
        $this->load->model('Mitra_model');
        $this->load->database();
        $this->Kerjasama_model->auto_update_status();
    }
    public function index()
    {
        $data['title'] = "Kerja Sama";
        $data['kerjasama'] = $this->Kerjasama_model->get_all();
        $data['mitra'] = $this->Mitra_model->get_all();
        $data['role'] = $this->session->userdata('role');

        $this->load->view('layout/header', $data);
        $this->load->view('kerjasama/index', $data);
        $this->load->view('layout/footer');
    }
    public function create()
    {
        if ($this->session->userdata('role') !== 'staff') {
            show_error("Anda tidak memiliki akses");
        }
        $data = [
            "no_surat" => $this->input->post('no_surat'),
            "judul" => $this->input->post('judul'),
            "mitra_id" => $this->input->post('mitra_id'),
            "jenis" => $this->input->post('jenis'),
            "pihak1" => $this->input->post('pihak1'),
            "pihak2" => $this->input->post('pihak2'),
            "tanggal_mulai" => $this->input->post('tanggal_mulai'),
            "tanggal_selesai" => $this->input->post('tanggal_selesai'),
            "status" => "Menunggu Verifikasi",
            "created_by" => $this->session->userdata('user_id'),
            "verified_by" => NULL,
            "verify_reason" => NULL
        ];
        if (!empty($_FILES['link_file']['name'])) {
            $config['upload_path'] = './uploads/kerjasama/';
            $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|ppt|pptx';
            $config['file_name'] = time() . "_" . $_FILES['link_file']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('link_file')) {
                $data['link_file'] = $this->upload->data('file_name');
            }
        }
        $this->Kerjasama_model->insert($data);
        $this->session->set_flashdata('success', "Berhasil menambah kerja sama (Menunggu Verifikasi)");
        redirect('kerjasama');
    }
    public function update()
    {
        if ($this->session->userdata('role') !== 'staff') {
            show_error("Anda tidak memiliki akses");
        }
        $id = $this->input->post('id');
        $data = [
            "no_surat" => $this->input->post('no_surat'),
            "judul" => $this->input->post('judul'),
            "mitra_id" => $this->input->post('mitra_id'),
            "jenis" => $this->input->post('jenis'),
            "pihak1" => $this->input->post('pihak1'),
            "pihak2" => $this->input->post('pihak2'),
            "tanggal_mulai" => $this->input->post('tanggal_mulai'),
            "tanggal_selesai" => $this->input->post('tanggal_selesai'),
            "status" => "Menunggu Verifikasi",
            "updated_by" => $this->session->userdata('user_id'),
            "verified_by" => NULL,
            "verify_reason" => NULL
        ];
        if (!empty($_FILES['link_file']['name'])) {
            $config['upload_path'] = './uploads/kerjasama/';
            $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|ppt|pptx';
            $config['file_name'] = time() . "_" . $_FILES['link_file']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('link_file')) {
                $data['link_file'] = $this->upload->data('file_name');
            }
        }
        $this->Kerjasama_model->update($id, $data);
        $this->session->set_flashdata('success', "Perubahan disimpan (Menunggu Verifikasi)");
        redirect('kerjasama');
    }
    public function delete($id)
    {
        if ($this->session->userdata('role') !== 'staff') {
            show_error("Anda tidak memiliki akses");
        }
        $this->Kerjasama_model->delete($id);
        $this->session->set_flashdata('success', "Data berhasil dihapus");
        redirect('kerjasama');
    }
    public function verifikasi($id)
    {
        if ($this->session->userdata('role') !== 'kabag') {
            show_error("Anda tidak memiliki akses");
        }
        $kabag_id = $this->session->userdata('user_id');
        $this->Kerjasama_model->verifikasi($id, $kabag_id);
        $this->session->set_flashdata("success", "Kerja sama berhasil diverifikasi");
        redirect('kerjasama');
    }
    public function tolak()
    {
        if ($this->session->userdata('role') !== 'kabag') {
            show_error("Anda tidak memiliki akses");
        }
        $id = $this->input->post('id');
        $reason = $this->input->post('alasan_penolakan');
        $kabag_id = $this->session->userdata('user_id');
        $this->Kerjasama_model->tolakVerifikasi($id, $kabag_id, $reason);

        $this->session->set_flashdata('success', 'Kerja sama berhasil ditolak.');
        redirect('kerjasama');
    }
    public function export()
    {
        $this->load->library('Fpdf_lib');
        $data = $this->Kerjasama_model->get_all();
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Laporan Rekapitulasi Data Kerja Sama', 0, 1, 'C');
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(10, 8, 'No', 1);
        $pdf->Cell(35, 8, 'No Surat', 1);
        $pdf->Cell(60, 8, 'Judul', 1);
        $pdf->Cell(40, 8, 'Mitra', 1);
        $pdf->Cell(50, 8, 'Jenis', 1);
        $pdf->Cell(30, 8, 'Mulai', 1);
        $pdf->Cell(30, 8, 'Selesai', 1);
        $pdf->Cell(25, 8, 'Status', 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 10);
        $no = 1;
        foreach ($data as $k) {
            $pdf->Cell(10, 8, $no++, 1);
            $pdf->Cell(35, 8, $k->no_surat, 1);
            $pdf->Cell(60, 8, $k->judul, 1);
            $pdf->Cell(40, 8, $k->nama_mitra, 1);
            $pdf->Cell(50, 8, $k->jenis, 1);
            $pdf->Cell(30, 8, $k->tanggal_mulai, 1);
            $pdf->Cell(30, 8, $k->tanggal_selesai, 1);
            $pdf->Cell(25, 8, $k->status, 1);
            $pdf->Ln();
        }
        $pdf->Ln(20);
        $pdf->SetX(175);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(60, 7, 'Mengetahui,', 0, 1, 'R');
        $pdf->SetX(210);
        $pdf->Cell(60, 7, 'Kepala Bagian', 0, 1, 'L');
        $pdf->Ln(18);
        $pdf->SetX(210);
        $pdf->Cell(60, 7, 'Syifa Nurdgaida Yutia, S.Tr., M.T', 0, 1, 'L');
        $pdf->Output('D', 'Laporan_Kerjasama.pdf');
    }
    public function draft()
    {
        $data['title'] = "Draft Kerja Sama";
        $data['kerjasama'] = $this->Kerjasama_model->get_all();
        $this->load->view('layout/header', $data);
        $this->load->view('kerjasama/draft', $data);
        $this->load->view('layout/footer');
    }
}
?>