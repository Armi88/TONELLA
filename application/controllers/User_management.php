<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER USER_MANAGEMENT - FIXED VERSION
 * ==========================================
 * Versi ini sudah diperbaiki untuk memastikan field 'name' tersimpan dan tampil dengan benar
 * 
 * CHANGES:
 * - Added debug logging
 * - Improved data validation
 * - Better error messages
 */

class User_management extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        // Cek login dan harus admin atau super_admin
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        // Cek apakah user adalah admin atau super_admin
        $user_role = $this->session->userdata('role');
        if ($user_role !== 'admin' && $user_role !== 'super_admin') {
            $this->session->set_flashdata('error', 'Access denied. Admin only.');
            redirect('dashboard');
        }
    }

    /**
     * Halaman manajemen user
     */
    public function index() {
        $data['title'] = 'User Management';
        $data['users'] = $this->User_model->get_all_users();
        
        // DEBUG: Log jumlah user
        log_message('debug', 'User Management: Loaded ' . count($data['users']) . ' users');
        
        $this->load->view('user_management/index', $data);
    }

    /**
     * Tambah user baru - FIXED VERSION
     */
    public function add() {
        if ($this->input->method() === 'post') {
            // Ambil data dari form
            $username = $this->input->post('username', TRUE);
            $email = $this->input->post('email', TRUE);
            $password = $this->input->post('password', TRUE);
            $role = $this->input->post('role', TRUE);
            $name = $this->input->post('name', TRUE);

            // DEBUG: Log semua input
            log_message('debug', '=== CREATE NEW USER ===');
            log_message('debug', 'Username: ' . $username);
            log_message('debug', 'Email: ' . $email);
            log_message('debug', 'Role: ' . $role);
            log_message('debug', 'Name: ' . ($name ? $name : 'EMPTY/NULL'));
            
            // Validasi input
            if (empty($username) || empty($email) || empty($password) || empty($role)) {
                $this->session->set_flashdata('error', 'All fields are required!');
                redirect('user_management');
                return;
            }

            // Validasi name tidak boleh kosong
            if (empty($name)) {
                $this->session->set_flashdata('error', 'Full Name is required!');
                redirect('user_management');
                return;
            }

            // Cek username sudah ada atau belum
            if ($this->User_model->username_exists($username)) {
                $this->session->set_flashdata('error', 'Username already exists!');
                redirect('user_management');
                return;
            }

            // Cek email sudah ada atau belum
            if ($this->User_model->email_exists($email)) {
                $this->session->set_flashdata('error', 'Email already exists!');
                redirect('user_management');
                return;
            }

            // Siapkan data untuk insert
            $data = [
                'username' => $username,
                'email' => $email,
                'password' => md5($password),
                'role' => $role,
                'name' => $name  // PENTING: Pastikan name terkirim!
            ];

            // DEBUG: Log data yang akan di-insert
            log_message('debug', 'Insert Data: ' . json_encode($data));

            // Insert ke database
            $insert_id = $this->User_model->insert_user($data);
            
            if ($insert_id) {
                // DEBUG: Log success
                log_message('debug', 'User created successfully with ID: ' . $insert_id);
                
                // Verify data yang baru di-insert
                $new_user = $this->User_model->get_by_id($insert_id);
                log_message('debug', 'Verify new user - Name: ' . ($new_user->name ?? 'NULL'));
                
                $this->session->set_flashdata('success', 'User "' . $name . '" added successfully!');
            } else {
                log_message('error', 'Failed to insert user');
                $this->session->set_flashdata('error', 'Failed to add user. Please check the logs.');
            }

            redirect('user_management');
        }
    }

    /**
     * Edit user
     */
    public function edit() {
        if ($this->input->method() === 'post') {
            $user_id = $this->input->post('user_id', TRUE);
            $username = $this->input->post('username', TRUE);
            $email = $this->input->post('email', TRUE);
            $password = $this->input->post('password', TRUE);
            $name = $this->input->post('name', TRUE); // Tambahkan field name

            // Validasi user exists
            $user = $this->User_model->get_by_id($user_id);
            if (!$user) {
                $this->session->set_flashdata('error', 'User not found.');
                redirect('user_management');
                return;
            }

            // Build update data
            $data = [];
            
            // Update username if provided and changed
            if (!empty($username) && $username !== $user->username) {
                if ($this->User_model->username_exists($username, $user_id)) {
                    $this->session->set_flashdata('error', 'Username already taken by another user.');
                    redirect('user_management');
                    return;
                }
                $data['username'] = $username;
            }

            // Update email if provided and changed
            if (!empty($email) && $email !== $user->email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata('error', 'Invalid email format.');
                    redirect('user_management');
                    return;
                }
                
                if ($this->User_model->email_exists($email, $user_id)) {
                    $this->session->set_flashdata('error', 'Email already used by another user.');
                    redirect('user_management');
                    return;
                }
                $data['email'] = $email;
            }

            // Update name if provided and changed
            if (!empty($name) && $name !== $user->name) {
                $data['name'] = $name;
            }

            // Update password if provided
            if (!empty($password)) {
                $data['password'] = md5($password);
            }

            // Check if there's anything to update
            if (empty($data)) {
                $this->session->set_flashdata('info', 'No changes detected.');
                redirect('user_management');
                return;
            }

            // Update user
            if ($this->User_model->update_user($user_id, $data)) {
                $this->session->set_flashdata('success', 'User updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update user.');
            }

            redirect('user_management');
        }
    }

    /**
     * Delete user
     */
    public function delete($id) {
        // Tidak bisa delete diri sendiri
        if ($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Cannot delete your own account.');
            redirect('user_management');
        }

        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'User deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete user.');
        }

        redirect('user_management');
    }
}