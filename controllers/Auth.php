<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Auth extends CI_Controller
{
    public function index()
    {
        $this->load->view('auth/login');
    }
    public function login()
    {
        $this->load->model('User_model');
        $email = $this->input->post('email');
        $password = $this->input->post('password');  // password biasa
        $user = $this->User_model->login_plaintext($email, $password);
        if ($user) {
            $this->session->set_userdata([
                'user_id' => $user->id,
                'role' => $user->role,
                'name' => $user->name,
                'logged_in' => TRUE
            ]);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau Password salah');
            redirect('auth');
        }
    }
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}