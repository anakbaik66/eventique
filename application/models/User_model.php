<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get user by email
     */
    public function get_by_email($email) {
        // Check in users table first, then fall back to user table
        $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
        $result = $this->db->get_where('users', array('email' => $email))->row();
        if (!$result) {
            $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
            $result = $this->db->get_where('user', array('email' => $email))->row();
        }
        return $result;
    }

    /**
     * Get user by ID
     */
    public function get_by_id($user_id) {
        // Check in users table first, then fall back to user table
        $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
        $result = $this->db->get_where('users', array('user_id' => $user_id))->row();
        if (!$result) {
            $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
            $result = $this->db->get_where('user', array('user_id' => $user_id))->row();
        }
        return $result;
    }

    /**
     * Create new user
     */
    public function create($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    /**
     * Check if email exists
     */
    public function email_exists($email) {
        $result = $this->db->get_where('users', array('email' => $email))->row();
        if (!$result) {
            $result = $this->db->get_where('user', array('email' => $email))->row();
        }
        return $result ? TRUE : FALSE;
    }

    /**
     * Verify password
     * Supports both MD5 (old) and bcrypt (new) hashing methods
     */
    public function verify_password($email, $password) {
        $user = $this->get_by_email($email);
        if (!$user) {
            return FALSE;
        }
        
        // Try bcrypt verification first (password_hash method)
        if (password_verify($password, $user->password)) {
            return $user;
        }
        
        // Fallback to MD5 (old method for backward compatibility)
        if (md5($password) === $user->password) {
            return $user;
        }
        
        return FALSE;
    }
}
