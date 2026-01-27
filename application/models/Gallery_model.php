<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all gallery items with optional filters
     */
    public function get_approved($kategori = null, $search = null) {
        $this->db->select('g.*, u.nama as uploader_name');
        $this->db->from('gallery g');
        $this->db->join('user u', 'g.user_id = u.user_id', 'left');
        // No status filter, no kategori filter - non-payment platform shows all gallery items
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('g.judul', $search);
            $this->db->or_like('g.deskripsi', $search);
            $this->db->group_end();
        }
        
        $this->db->order_by('g.gallery_id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get all gallery items (no status filtering in non-payment platform)
     */
    public function get_by_status($status) {
        $this->db->select('g.*, u.nama as uploader_name');
        $this->db->from('gallery g');
        $this->db->join('user u', 'g.user_id = u.user_id', 'left');
        // Status parameter ignored - non-payment shows all items
        $this->db->order_by('g.gallery_id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get user's favorite gallery items
     */
    public function get_user_favorites($user_id) {
        $this->db->select('g.*, u.nama as uploader_name');
        $this->db->from('gallery_favorites gf');
        $this->db->join('gallery g', 'gf.gallery_id = g.gallery_id');
        $this->db->join('user u', 'g.user_id = u.user_id', 'left');
        $this->db->where('gf.user_id', $user_id);
        // No status filter - non-payment platform
        $this->db->order_by('gf.tanggal_ditambahkan', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Check if user has favorited a gallery item
     */
    public function is_favorited($user_id, $gallery_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('gallery_id', $gallery_id);
        return $this->db->get('gallery_favorites')->num_rows() > 0;
    }

    /**
     * Add gallery item to favorites
     */
    public function add_favorite($user_id, $gallery_id) {
        $data = array(
            'user_id' => $user_id,
            'gallery_id' => $gallery_id,
            'tanggal_ditambahkan' => date('Y-m-d H:i:s')
        );
        return $this->db->insert('gallery_favorites', $data);
    }

    /**
     * Remove gallery item from favorites
     */
    public function remove_favorite($user_id, $gallery_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('gallery_id', $gallery_id);
        return $this->db->delete('gallery_favorites');
    }

    /**
     * Create new gallery item
     */
    public function create($data) {
        return $this->db->insert('gallery', $data);
    }

    /**
     * Update gallery (status update removed - non-payment platform)
     */
    public function update_status($gallery_id, $status) {
        // No-op: status_verifikasi column doesn't exist in non-payment platform
        return true;
    }

    /**
     * Get gallery categories (not used - non-payment platform)
     */
    public function get_categories() {
        // kategori column doesn't exist in gallery table
        // Non-payment platform gallery is for event photos only, no categorization
        return array();
    }

    /**
     * Get gallery item by ID
     */
    public function get_by_id($gallery_id) {
        $this->db->select('g.*, u.nama as uploader_name');
        $this->db->from('gallery g');
        $this->db->join('user u', 'g.user_id = u.user_id', 'left');
        $this->db->where('g.gallery_id', $gallery_id);
        return $this->db->get()->row();
    }

    /**
     * Delete gallery item
     */
    public function delete($gallery_id) {
        // First delete from favorites
        $this->db->where('gallery_id', $gallery_id);
        $this->db->delete('gallery_favorites');
        
        // Then delete the gallery item
        return $this->db->delete('gallery', array('gallery_id' => $gallery_id));
    }
}