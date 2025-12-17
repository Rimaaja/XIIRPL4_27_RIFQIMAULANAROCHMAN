<?php
class User_model extends CI_Model {
    public function get_user($email, $password) {
        $this->db->where('email', $email);
        $this->db->group_start();
        $this->db->where('password', md5($password));
        $this->db->or_where('password', $password);
        $this->db->group_end();
        return $this->db->get('users')->row();
    }
    public function login_plaintext($email, $password)
{
    return $this->db->get_where('users', [
        'email'    => $email,
        'password' => $password
    ])->row();
}
}
