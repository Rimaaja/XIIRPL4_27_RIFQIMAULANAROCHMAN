<?php
class Pengguna_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get("users")->result();
    }
    public function insert($data) {
        return $this->db->insert("users", $data);
    }
    public function update($id, $data) {
        $this->db->where("id", $id);
        return $this->db->update("users", $data);
    }
    public function delete($id) {
        $this->db->where("id", $id);
        return $this->db->delete("users");
    }
}
