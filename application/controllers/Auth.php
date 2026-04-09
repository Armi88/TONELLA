<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session', 'email']);
        $this->load->helper(['url', 'form', 'string']);
    }

    /**
     * Halaman login (default untuk user biasa)
     */
    public function index(){
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    /**
     * Halaman login admin dengan .cgk extension
     * Akses via: your-domain.com/auth/login.cgk
     */
    public function login_cgk(){
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        // Load view khusus admin
        $this->load->view('auth/login_admin');
    }

    /**
     * Proses login
     */
    public function login(){
        if ($this->input->method() === 'post') {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password', TRUE);

            $user = $this->User_model->check($username, $password);

            if ($user) {
                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'name'      => isset($user->name) ? $user->name : $user->username,
                    'role'      => isset($user->role) ? $user->role : 'user',
                    'avatar'    => isset($user->avatar) ? $user->avatar : null,
                    'logged_in' => TRUE
                ]);

                // Redirect based on role
                if($user->role === 'admin' || $user->role === 'super_admin') {
                    redirect('dashboard');
                } else {
                    redirect('dashboard');
                }
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                
                // Redirect back to appropriate login page
                $referer = $this->input->server('HTTP_REFERER');
                if(strpos($referer, 'login.cgk') !== false || strpos($referer, 'login_cgk') !== false) {
                    redirect('auth/login_cgk');
                } else {
                    redirect('auth');
                }
            }
        } else {
            redirect('auth'); 
        }
    }

    /**
 * Halaman Register dengan deteksi role otomatis
 */
public function register(){
    if ($this->session->userdata('logged_in')) {
        redirect('dashboard');
    }

    if($this->input->method() === 'post'){
        $this->load->library('form_validation');
        
        $username = $this->input->post('username', TRUE);
        
        // Deteksi role berdasarkan suffix
        $role = 'user'; // Default role
        if (preg_match('/\.cgk$/i', $username)) {
            $role = 'admin';
        } elseif (preg_match('/\.IT$/i', $username)) {
            $role = 'super_admin';
        }
        
        // Validasi
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|max_length[50]|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Password Confirmation', 'required|matches[password]');
        $this->form_validation->set_rules('name', 'Full Name', 'required|trim|min_length[3]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->load->view('auth/register');
        } else {
            $data = [
                'username' => $username,
                'email'    => $this->input->post('email', TRUE),
                'password' => md5($this->input->post('password', TRUE)),
                'name'     => $this->input->post('name', TRUE),
                'role'     => $role // Role otomatis
            ];

            $user_id = $this->User_model->insert_user($data);

            if($user_id){
                $role_text = ($role === 'admin') ? 'Administrator' : (($role === 'super_admin') ? 'Super Administrator' : 'User');
                $this->session->set_flashdata('success', "Registrasi berhasil sebagai {$role_text}! Silakan login.");
                redirect('auth');
            } else {
                $this->session->set_flashdata('error', 'Registrasi gagal. Silakan coba lagi.');
                $this->load->view('auth/register');
            }
        }
    } else {
        $this->load->view('auth/register');
    }
}
    /**
     * Logout
     */
    public function logout(){
        $this->session->unset_userdata(['user_id', 'username', 'name', 'role', 'logged_in']);
        $this->session->sess_destroy();
        redirect('auth');
    }

    /**
     * Forgot Password Page
     */
    public function forgot_password(){
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        if($this->input->method() === 'post'){
            $email = $this->input->post('email', TRUE);
            $user  = $this->User_model->get_by_email($email);

            if($user){
                // Generate 6-digit OTP
                $otp_code = random_string('numeric', 6);
                $expires_at = date('Y-m-d H:i:s', strtotime('+30 minutes'));

                // Save OTP to database
                if($this->User_model->create_reset_code($user->id, $otp_code, $expires_at)){
                    // Send email with OTP
                    $this->email->from('no-reply@yourdomain.com', 'TINA System');
                    $this->email->to($email);
                    $this->email->subject('Password Reset OTP');
                    $this->email->message("Your OTP code is: <strong>{$otp_code}</strong><br>This code will expire in 30 minutes.");

                    if($this->email->send()){
                        $this->session->set_userdata('reset_user_id', $user->id);
                        $this->session->set_flashdata('success', 'OTP has been sent to your email.');
                        redirect('auth/verify_otp');
                    } else {
                        $this->session->set_flashdata('error', 'Failed to send email. Please try again.');
                    }
                }
            } else {
                $this->session->set_flashdata('error', 'Email not found.');
            }
            $this->load->view('auth/forgot_password');
        } else {
            $this->load->view('auth/forgot_password');
        }
    }

    /*
     * Verify OTP Page
     
    public function verify_otp(){
        if(!$this->session->userdata('reset_user_id')){
            redirect('auth/forgot_password');
        }

        if($this->input->method() === 'post'){
            $otp_code = $this->input->post('otp_code', TRUE);
            $user_id  = $this->session->userdata('reset_user_id');

            $reset = $this->User_model->validate_otp_code($user_id, $otp_code);

            if($reset){
                $this->session->set_userdata('verified_otp', true);
                redirect('auth/reset_password');
            } else {
                $this->session->set_flashdata('error', 'Invalid or expired OTP code.');
                $this->load->view('auth/verify_otp');
            }
        } else {
            $this->load->view('auth/verify_otp');
        }
    }*/

    /**
     * Reset Password Page
     */
    public function reset_password(){
        if(!$this->session->userdata('verified_otp') || !$this->session->userdata('reset_user_id')){
            redirect('auth/forgot_password');
        }

        if($this->input->method() === 'post'){
            $password = $this->input->post('password', TRUE);
            $password_confirm = $this->input->post('password_confirm', TRUE);

            if($password !== $password_confirm){
                $this->session->set_flashdata('error', 'Passwords do not match.');
                $this->load->view('auth/reset_password');
                return;
            }

            $user_id = $this->session->userdata('reset_user_id');
            $new_password = md5($password);

            if($this->User_model->update_password($user_id, $new_password)){
                // Mark OTP as used
                $reset = $this->User_model->validate_otp_code($user_id, '');
                if($reset){
                    $this->User_model->mark_code_used($reset->id);
                }

                $this->session->unset_userdata(['reset_user_id', 'verified_otp']);
                $this->session->set_flashdata('success', 'Password has been reset successfully. Please login.');
                redirect('auth');
            } else {
                $this->session->set_flashdata('error', 'Failed to reset password.');
                $this->load->view('auth/reset_password');
            }
        } else {
            $this->load->view('auth/reset_password');
        }
    }
}