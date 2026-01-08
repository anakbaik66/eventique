<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Create new review
     */
    public function create($data) {
        return $this->db->insert('review_vendor', $data);
    }

    /**
     * Get reviews by customer
     */
    public function get_by_user($user_id) {
        $this->db->select('rv.*, v.nama_usaha as vendor_name, v.kategori_layanan');
        $this->db->from('review_vendor rv');
        $this->db->join('vendor v', 'rv.vendor_id = v.vendor_id');
        $this->db->where('rv.user_id', $user_id);
        $this->db->order_by('rv.tanggal_review', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get reviews by customer (alias for get_by_user)
     */
    public function get_by_customer($user_id) {
        return $this->get_by_user($user_id);
    }

    /**
     * Get reviews by vendor
     */
    public function get_by_vendor($vendor_id) {
        $this->db->select('rv.*, u.nama as customer_name');
        $this->db->from('review_vendor rv');
        $this->db->join('user u', 'rv.user_id = u.user_id');
        $this->db->where('rv.vendor_id', $vendor_id);
        $this->db->order_by('rv.tanggal_review', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get review by ID
     */
    public function get_by_id($review_id) {
        return $this->db->get_where('review_vendor', array('review_id' => $review_id))->row();
    }

    /**
     * Get vendor review statistics
     */
    public function get_vendor_stats($vendor_id) {
        $stats = array();
        
        // Total reviews
        $this->db->where('vendor_id', $vendor_id);
        $stats['total_reviews'] = $this->db->count_all_results('review_vendor');
        
        // Average rating
        $this->db->select_avg('rating');
        $this->db->where('vendor_id', $vendor_id);
        $result = $this->db->get('review_vendor')->row();
        $stats['avg_rating'] = $result ? round($result->rating, 1) : 0;
        
        // Rating distribution
        for ($i = 1; $i <= 5; $i++) {
            $this->db->where('vendor_id', $vendor_id);
            $this->db->where('rating', $i);
            $stats['rating_' . $i] = $this->db->count_all_results('review_vendor');
        }
        
        return $stats;
    }

    /**
     * Update review
     */
    public function update($review_id, $data) {
        $this->db->where('review_id', $review_id);
        return $this->db->update('review_vendor', $data);
    }

    /**
     * Delete review
     */
    public function delete($review_id) {
        return $this->db->delete('review_vendor', array('review_id' => $review_id));
    }

    /**
     * Check if user already reviewed vendor for specific request
     */
    public function has_reviewed($user_id, $vendor_id, $request_id = null) {
        $this->db->where('user_id', $user_id);
        $this->db->where('vendor_id', $vendor_id);
        if ($request_id) {
            $this->db->where('request_id', $request_id);
        }
        return $this->db->count_all_results('review_vendor') > 0;
    }

    /**
     * Get recent reviews for homepage/dashboard
     */
    public function get_recent($limit = 5) {
        $this->db->select('rv.*, v.nama_usaha as vendor_name, u.nama as customer_name');
        $this->db->from('review_vendor rv');
        $this->db->join('vendor v', 'rv.vendor_id = v.vendor_id');
        $this->db->join('user u', 'rv.user_id = u.user_id');
        $this->db->where('v.status_verifikasi', 'terverifikasi');
        $this->db->order_by('rv.tanggal_review', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * Get top rated vendors
     */
    public function get_top_vendors($limit = 10) {
        $this->db->select('v.*, AVG(rv.rating) as avg_rating, COUNT(rv.review_id) as total_reviews');
        $this->db->from('vendor v');
        $this->db->join('review_vendor rv', 'v.vendor_id = rv.vendor_id');
        $this->db->where('v.status_verifikasi', 'terverifikasi');
        $this->db->group_by('v.vendor_id');
        $this->db->having('total_reviews >=', 3); // At least 3 reviews
        $this->db->order_by('avg_rating', 'DESC');
        $this->db->order_by('total_reviews', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}