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
        return $this->db->get_where('user', array('email' => $email))->row();
    }

    /**
     * Get user by ID
     */
    public function get_by_id($user_id) {
        return $this->db->get_where('user', array('user_id' => $user_id))->row();
    }

    /**
     * Create new user
     */
    public function create($data) {
        $this->db->insert('user', $data);
        return $this->db->insert_id();
    }

    /**
     * Check if email exists
     */
    public function email_exists($email) {
        $result = $this->db->get_where('user', array('email' => $email))->row();
        return $result ? TRUE : FALSE;
    }

    /**
     * Verify password
     */
    public function verify_password($email, $password) {
        $user = $this->get_by_email($email);
        if ($user && password_verify($password, $user->password_hash)) {
            return $user;
        }
        return FALSE;
    }
}
