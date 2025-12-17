<?php
class Mitra_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    public function get_all() {
        return $this->db->get("mitra")->result();
    }
    public function insert($data) {
        return $this->db->insert("mitra", $data);
    }
    public function update($id, $data) {
        $this->db->where("mitra_id", $id);
        return $this->db->update("mitra", $data);   
    }
    public function delete($id) {
        $this->db->where("mitra_id", $id);
        return $this->db->delete("mitra");
    }
}
