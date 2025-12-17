<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Laporan extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model("Kerjasama_model");
        $this->load->database();
    }
    public function index()
    {
        $data['aktif']     = $this->db->where('status', 'Aktif')->count_all_results('kerjasama');
        $data['proses']    = $this->db->where('status', 'Proses')->count_all_results('kerjasama');
        $data['nonaktif']  = $this->db->where('status', 'Nonaktif')->count_all_results('kerjasama');
        $data['mitra'] = $this->db->count_all('mitra');
        $bulanData = $this->db->query("
            SELECT DATE_FORMAT(MIN(tanggal_mulai), '%M') AS bulan,
                   COUNT(*) AS jumlah
            FROM kerjasama
            WHERE tanggal_mulai IS NOT NULL
            GROUP BY YEAR(tanggal_mulai), MONTH(tanggal_mulai)
            ORDER BY YEAR(MIN(tanggal_mulai)), MONTH(MIN(tanggal_mulai))
        ")->result_array();
        $data['bulan']        = json_encode(array_column($bulanData, 'bulan'));
        $data['jumlah_bulan'] = json_encode(array_column($bulanData, 'jumlah'));
        $tahunData = $this->db->query("
            SELECT YEAR(tanggal_mulai) AS tahun,
                   COUNT(*) AS jumlah
            FROM kerjasama
            WHERE tanggal_mulai IS NOT NULL
            GROUP BY YEAR(tanggal_mulai)
            ORDER BY YEAR(tanggal_mulai)
        ")->result_array();
        $data['tahun']            = json_encode(array_column($tahunData, 'tahun'));
        $data['jumlah_per_tahun'] = json_encode(array_column($tahunData, 'jumlah'));
        $data['title'] = "Laporan";
        $this->load->view('layout/header', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('layout/footer');
    }
}
?>
