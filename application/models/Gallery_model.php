<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get approved gallery items with optional filters
     */
    public function get_approved($kategori = null, $search = null) {
        $this->db->select('g.*, u.nama as uploader_name');
        $this->db->from('gallery g');
        $this->db->join('user u', 'g.user_id = u.user_id', 'left');
        $this->db->where('g.status_verifikasi', 'disetujui');
        
        if (!empty($kategori)) {
            $this->db->where('g.kategori', $kategori);
        }
        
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
     * Get gallery items by status
     */
    public function get_by_status($status) {
        $this->db->select('g.*, u.nama as uploader_name');
        $this->db->from('gallery g');
        $this->db->join('user u', 'g.user_id = u.user_id', 'left');
        $this->db->where('g.status_verifikasi', $status);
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
        $this->db->where('g.status_verifikasi', 'disetujui');
        $this->db->order_by('gf.tanggal_simpan', 'DESC');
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
            'tanggal_simpan' => date('Y-m-d H:i:s')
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
     * Update gallery status
     */
    public function update_status($gallery_id, $status) {
        $this->db->where('gallery_id', $gallery_id);
        return $this->db->update('gallery', array('status_verifikasi' => $status));
    }

    /**
     * Get gallery categories
     */
    public function get_categories() {
        $this->db->select('kategori');
        $this->db->from('gallery');
        $this->db->where('status_verifikasi', 'disetujui');
        $this->db->where('kategori IS NOT NULL');
        $this->db->group_by('kategori');
        $this->db->order_by('kategori', 'ASC');
        $result = $this->db->get()->result();
        
        $categories = array();
        foreach ($result as $row) {
            $categories[] = $row->kategori;
        }
        
        return $categories;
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