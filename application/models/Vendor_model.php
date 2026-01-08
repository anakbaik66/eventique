<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all vendors
     */
    public function get_all() {
        return $this->db->get('vendor')->result();
    }

    /**
     * Get verified vendors only
     */
    public function get_verified() {
        return $this->db->get_where('vendor', array('status_verifikasi' => 'terverifikasi'))->result();
    }

    /**
     * Get vendor by ID
     */
    public function get_by_id($vendor_id) {
        return $this->db->get_where('vendor', array('vendor_id' => $vendor_id))->row();
    }

    /**
     * Get vendors by category
     */
    public function get_by_category($kategori) {
        $this->db->where('kategori_layanan', $kategori);
        $this->db->where('status_verifikasi', 'terverifikasi');
        return $this->db->get('vendor')->result();
    }

    /**
     * Create vendor
     */
    public function create($data) {
        $this->db->insert('vendor', $data);
        return $this->db->insert_id();
    }

    /**
     * Update vendor
     */
    public function update($vendor_id, $data) {
        $this->db->where('vendor_id', $vendor_id);
        return $this->db->update('vendor', $data);
    }

    /**
     * Delete vendor
     */
    public function delete($vendor_id) {
        return $this->db->delete('vendor', array('vendor_id' => $vendor_id));
    }

    /**
     * Get available vendors by budget (not already selected and within remaining budget)
     */
    public function get_available_by_budget($remaining_budget, $event_id) {
        $this->db->select('vendor_id, nama_usaha, kategori_layanan, harga_minimal, alamat, kontak, deskripsi');
        $this->db->from('vendor');
        $this->db->where('status_verifikasi', 'terverifikasi');
        $this->db->where('harga_minimal <=', $remaining_budget);
        $this->db->where("vendor_id NOT IN (SELECT vendor_id FROM event_vendor WHERE event_id = $event_id)", NULL, FALSE);
        $this->db->order_by('harga_minimal', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get vendor with reviews
     */
    public function get_with_reviews($vendor_id) {
        $vendor = $this->get_by_id($vendor_id);
        if ($vendor) {
            $this->db->select('rv.*, u.nama as reviewer_name');
            $this->db->from('review_vendor rv');
            $this->db->join('user u', 'rv.user_id = u.user_id');
            $this->db->where('rv.vendor_id', $vendor_id);
            $this->db->order_by('rv.tanggal_review', 'DESC');
            $vendor->reviews = $this->db->get()->result();
            
            // Calculate average rating
            $this->db->select_avg('rating');
            $this->db->from('review_vendor');
            $this->db->where('vendor_id', $vendor_id);
            $avg = $this->db->get()->row();
            $vendor->avg_rating = $avg ? round($avg->rating, 1) : 0;
        }
        return $vendor;
    }

    /**
     * Get vendor by linked user id
     */
    public function get_by_user($user_id) {
        return $this->db->get_where('vendor', array('user_id' => $user_id))->row();
    }

    /**
     * Get events assigned to a vendor
     */
    public function get_events($vendor_id) {
        $this->db->select('e.event_id, e.nama_event, e.tanggal_event, e.lokasi_event, e.status_event, e.total_anggaran, e.deskripsi_event, ev.peran_vendor');
        $this->db->from('event_vendor ev');
        $this->db->join('event e', 'ev.event_id = e.event_id');
        $this->db->where('ev.vendor_id', $vendor_id);
        $this->db->order_by('e.tanggal_event', 'ASC');
        return $this->db->get()->result();
    }
}
