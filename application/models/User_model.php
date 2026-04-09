<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';
    protected $reset_table = 'password_resets';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Check login user
     */
    public function check($username, $password)
    {
        $this->db->where('username', $username);
        $this->db->where('password', md5($password));
        $query = $this->db->get($this->table);

        if ($query->num_rows() === 1) {
            return $query->row();
        }
        return false;
    }

    /**
     * Get all users (untuk admin)
     */
    public function get_all_users()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Get user by email
     */
    public function get_by_email($email)
    {
        return $this->db->get_where($this->table, ['email' => $email])->row();
    }

    /**
     * Get user by username - METHOD YANG DITAMBAHKAN
     */
    public function get_by_username($username)
    {
        return $this->db->get_where($this->table, ['username' => $username])->row();
    }

    /**
     * Get user by ID
     */
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    /**
     * Update user
     */
    public function update_user($id, $data)
    {
        if (empty($id) || empty($data)) {
            return false;
        }
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Insert new user
     */
    public function insert_user($data)
    {
        // Cek apakah kolom ada di database
        $fields = $this->db->list_fields($this->table);
        
        $insert_data = [
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role'     => isset($data['role']) ? $data['role'] : 'user'
        ];
        
        // Tambahkan 'name' hanya jika kolom ada
        if (in_array('name', $fields) && isset($data['name'])) {
            $insert_data['name'] = $data['name'];
        }

        if ($this->db->insert($this->table, $insert_data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * Delete user
     */
    public function delete_user($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    /**
     * Check if username exists (excluding specific user_id) - METHOD TAMBAHAN
     */
    public function username_exists($username, $exclude_id = null)
    {
        $this->db->where('username', $username);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Check if email exists (excluding specific user_id) - METHOD TAMBAHAN
     */
    public function email_exists($email, $exclude_id = null)
    {
        $this->db->where('email', $email);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /* ==================== OTP CODE METHODS ==================== */

    /**
     * Create reset OTP code
     */
    public function create_reset_code($user_id, $otp_code, $expires_at)
    {
        // Delete old unused codes for this user
        $this->db->where('user_id', $user_id);
        $this->db->where('used', 0);
        $this->db->delete($this->reset_table);

        // Insert new OTP code
        $data = [
            'user_id' => $user_id,
            'token' => $otp_code,
            'expires_at' => $expires_at,
            'used' => 0
        ];

        return $this->db->insert($this->reset_table, $data);
    }

    /**
     * Validate OTP code
     */
    public function validate_otp_code($user_id, $otp_code)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('token', $otp_code);
        $this->db->where('used', 0);
        $this->db->where('expires_at >', date('Y-m-d H:i:s'));
        
        return $this->db->get($this->reset_table)->row();
    }

    /**
     * Update password
     */
    public function update_password($user_id, $new_password)
    {
        $this->db->where('id', $user_id);
        return $this->db->update($this->table, ['password' => $new_password]);
    }

    /**
     * Mark code as used
     */
    public function mark_code_used($reset_id)
    {
        $this->db->where('id', $reset_id);
        return $this->db->update($this->reset_table, ['used' => 1]);
    }

    /**
     * Clean expired codes (untuk cron job)
     */
    public function clean_expired_codes()
    {
        $this->db->where('expires_at <', date('Y-m-d H:i:s'));
        return $this->db->delete($this->reset_table);
    }

    /**
     * Check if user has valid OTP
     */
    public function has_valid_otp($user_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('used', 0);
        $this->db->where('expires_at >', date('Y-m-d H:i:s'));
        
        return $this->db->count_all_results($this->reset_table) > 0;
    }
}