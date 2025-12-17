<?php
class Kerjasama_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    public function get_all()
    {
        $this->db->select("
            kerjasama.*,
            mitra.nama_mitra,
            u1.name AS created_by_name,
            u2.name AS updated_by_name
        ");
        $this->db->from("kerjasama");
        $this->db->join("mitra", "mitra.mitra_id = kerjasama.mitra_id", "left");
        $this->db->join("users u1", "u1.id = kerjasama.created_by", "left");
        $this->db->join("users u2", "u2.id = kerjasama.updated_by", "left");
        $this->db->order_by("kerjasama_id", "DESC");

        return $this->db->get()->result();
    }
    public function insert($data)
    {
        return $this->db->insert("kerjasama", $data);
    }
    public function update($id, $data)
    {
        $this->db->where("kerjasama_id", $id);
        return $this->db->update("kerjasama", $data);
    }
    public function delete($id)
    {
        $this->db->where("kerjasama_id", $id);
        return $this->db->delete("kerjasama");
    }
    public function verifikasi($id, $kabag_id)
    {
        $this->db->where("kerjasama_id", $id);
        return $this->db->update("kerjasama", [
            "verified_by" => $kabag_id,
            "status" => "Aktif",
            "verify_reason" => NULL
        ]);
    }
    public function tolakVerifikasi($id, $kabag_id, $reason)
    {
        $this->db->where("kerjasama_id", $id);
        return $this->db->update("kerjasama", [
            "verified_by" => $kabag_id,
            "status" => "Ditolak",
            "verify_reason" => $reason,
        ]);
    }
    public function auto_update_status()
    {
        $today = date("Y-m-d");
        $this->db->query("
            UPDATE kerjasama
            SET status = 'Aktif'
            WHERE verified_by IS NOT NULL
              AND '$today' >= tanggal_mulai
              AND '$today' < tanggal_selesai
              AND status NOT IN ('Ditolak')
        ");
        $this->db->query("
            UPDATE kerjasama
            SET status = 'Nonaktif'
            WHERE '$today' >= tanggal_selesai
        ");
    }
    public function count_by_status($status)
    {
        return $this->db->where("status", $status)->count_all_results("kerjasama");
    }
    public function get_bulan()
    {
        return array_column(
            $this->db->query("
                SELECT MONTHNAME(tanggal_mulai) AS bulan
                FROM kerjasama
                WHERE tanggal_mulai IS NOT NULL
                GROUP BY YEAR(tanggal_mulai), MONTH(tanggal_mulai)
                ORDER BY YEAR(tanggal_mulai), MONTH(tanggal_mulai)
            ")->result_array(),
            'bulan'
        );
    }
    public function get_jumlah_per_bulan()
    {
        return array_column(
            $this->db->query("
                SELECT COUNT(*) AS jumlah
                FROM kerjasama
                WHERE tanggal_mulai IS NOT NULL
                GROUP BY YEAR(tanggal_mulai), MONTH(tanggal_mulai)
                ORDER BY YEAR(tanggal_mulai), MONTH(tanggal_mulai)
            ")->result_array(),
            'jumlah'
        );
    }
    public function getKerjasamaAkanHabis()
    {
        return $this->db->query("
            SELECT k.*, m.nama_mitra
            FROM kerjasama k
            LEFT JOIN mitra m ON k.mitra_id = m.mitra_id
            WHERE k.tanggal_selesai BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
            ORDER BY k.tanggal_selesai ASC
        ")->result();
    }
    public function searchByJudul($judul)
    {
        $this->db->select("k.*, m.nama_mitra");
        $this->db->from("kerjasama k");
        $this->db->join("mitra m", "k.mitra_id = m.mitra_id", "left");
        $this->db->like("k.judul", $judul);
        $this->db->order_by("k.tanggal_mulai", "DESC");
        return $this->db->get()->result();
    }

    public function filterData($jenis, $status, $tanggalMulai)
    {
        $this->db->select("k.*, m.nama_mitra");
        $this->db->from("kerjasama k");
        $this->db->join("mitra m", "k.mitra_id = m.mitra_id", "left");

        if ($jenis != "")
            $this->db->where("k.jenis", $jenis);
        if ($status != "")
            $this->db->where("k.status", $status);
        if ($tanggalMulai != "")
            $this->db->where("k.tanggal_mulai >=", $tanggalMulai);

        $this->db->order_by("k.tanggal_mulai", "DESC");

        return $this->db->get()->result();
    }
    public function get_tahun()
    {
        return array_column(
            $this->db->query("
                SELECT YEAR(tanggal_mulai) AS tahun
                FROM kerjasama
                WHERE tanggal_mulai IS NOT NULL
                GROUP BY YEAR(tanggal_mulai)
                ORDER BY YEAR(tanggal_mulai)
            ")->result_array(),
            'tahun'
        );
    }
    public function get_jumlah_per_tahun()
    {
        return array_column(
            $this->db->query("
                SELECT COUNT(*) AS jumlah
                FROM kerjasama
                WHERE tanggal_mulai IS NOT NULL
                GROUP BY YEAR(tanggal_mulai)
                ORDER BY YEAR(tanggal_mulai)
            ")->result_array(),
            'jumlah'
        );
    }
}
?>