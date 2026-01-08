<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tema_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all themes
     */
    public function get_all() {
        return $this->db->get('tema')->result();
    }

    /**
     * Get theme by ID
     */
    public function get_by_id($tema_id) {
        return $this->db->get_where('tema', array('tema_id' => $tema_id))->row();
    }

    /**
     * Get themes by category
     */
    public function get_by_category($kategori) {
        return $this->db->get_where('tema', array('kategori' => $kategori))->result();
    }

    /**
     * Get favorite themes for user
     */
    public function get_favorites($user_id) {
        $this->db->select('t.*, ft.tanggal_simpan');
        $this->db->from('tema t');
        $this->db->join('favorite_tema ft', 't.tema_id = ft.tema_id');
        $this->db->where('ft.user_id', $user_id);
        $this->db->order_by('ft.tanggal_simpan', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Add theme to favorites
     */
    public function add_favorite($user_id, $tema_id) {
        // Check if already favorited
        $existing = $this->db->get_where('favorite_tema', array(
            'user_id' => $user_id,
            'tema_id' => $tema_id
        ))->row();
        
        if ($existing) {
            return FALSE; // Already favorited
        }
        
        $this->db->insert('favorite_tema', array(
            'user_id' => $user_id,
            'tema_id' => $tema_id
        ));
        return $this->db->insert_id();
    }

    /**
     * Remove theme from favorites
     */
    public function remove_favorite($user_id, $tema_id) {
        return $this->db->delete('favorite_tema', array(
            'user_id' => $user_id,
            'tema_id' => $tema_id
        ));
    }

    /**
     * Check if theme is favorited by user
     */
    public function is_favorite($user_id, $tema_id) {
        $result = $this->db->get_where('favorite_tema', array(
            'user_id' => $user_id,
            'tema_id' => $tema_id
        ))->row();
        return $result ? TRUE : FALSE;
    }

    /**
     * Get unique categories
     */
    public function get_categories() {
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->from('tema');
        $this->db->order_by('kategori', 'ASC');
        return $this->db->get()->result();
    }
}
