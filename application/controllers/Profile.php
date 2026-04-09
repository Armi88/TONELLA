<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        // Cek login dulu
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /**
     * Tampilkan halaman profile
     */
    public function index() {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Profile';
        $data['user']  = $this->User_model->get_by_id($user_id);

        $this->load->view('profile/index', $data);
    }

    /**
     * Update profile user
     */
    public function update() {
        $user_id = $this->session->userdata('user_id');

        if ($this->input->method() === 'post') {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password', TRUE);

            // Data yang akan diupdate
            $updateData = [];

            if (!empty($username)) {
                $updateData['username'] = $username;
            }

            // Kalau ada password baru
            if (!empty($password)) {
                $updateData['password'] = md5($password); // masih pakai md5 sesuai DB
            }
            
            // Handle avatar upload
            if (!empty($_FILES['avatar']['name'])) {
                $config['upload_path']   = './assets/images/profile/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048; // 2MB max
                $config['file_name']     = 'avatar_' . $user_id . '_' . time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('avatar')) {
                    $uploadData = $this->upload->data();
                    $updateData['avatar'] = $uploadData['file_name'];
                    
                    // Update session
                    $this->session->set_userdata('avatar', $uploadData['file_name']);

                    // Remove old avatar if exists
                    $old_user_data = $this->User_model->get_by_id($user_id);
                    if ($old_user_data && !empty($old_user_data->avatar) && file_exists('./assets/images/profile/' . $old_user_data->avatar)) {
                        unlink('./assets/images/profile/' . $old_user_data->avatar);
                    }
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('profile');
                    return;
                }
            }

            // Eksekusi update
            $updated = $this->User_model->update_user($user_id, $updateData);

            if ($updated) {
                $this->session->set_flashdata('success', 'Profil updated successfully.');
            } else {
                $this->session->set_flashdata('error', 'Profile failed to update.');
            }

            redirect('profile');
        } else {
            redirect('profile');
        }
    }
}
