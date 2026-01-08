<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_request_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Create new vendor request
     */
    public function create($data) {
        return $this->db->insert('vendor_requests', $data);
    }

    /**
     * Get requests by customer
     */
    public function get_by_user($user_id) {
        $this->db->select('vr.*, v.nama_usaha as vendor_name, v.kategori_layanan, v.whatsapp as vendor_whatsapp, e.nama_event');
        $this->db->from('vendor_requests vr');
        $this->db->join('vendor v', 'vr.vendor_id = v.vendor_id');
        $this->db->join('event e', 'vr.event_id = e.event_id', 'left');
        $this->db->where('vr.user_id', $user_id);
        $this->db->order_by('vr.tanggal_request', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get requests by vendor
     */
    public function get_by_vendor($vendor_id) {
        $this->db->select('vr.*, u.nama as customer_name, u.email as customer_email, e.nama_event');
        $this->db->from('vendor_requests vr');
        $this->db->join('user u', 'vr.user_id = u.user_id');
        $this->db->join('event e', 'vr.event_id = e.event_id', 'left');
        $this->db->where('vr.vendor_id', $vendor_id);
        $this->db->order_by('vr.tanggal_request', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get request by ID
     */
    public function get_by_id($request_id) {
        return $this->db->get_where('vendor_requests', array('request_id' => $request_id))->row();
    }

    /**
     * Get request detail with related data
     */
    public function get_detail($request_id) {
        $this->db->select('vr.*, u.nama as customer_name, u.email as customer_email, v.nama_usaha as vendor_name, v.whatsapp as vendor_whatsapp, e.nama_event');
        $this->db->from('vendor_requests vr');
        $this->db->join('user u', 'vr.user_id = u.user_id');
        $this->db->join('vendor v', 'vr.vendor_id = v.vendor_id');
        $this->db->join('event e', 'vr.event_id = e.event_id', 'left');
        $this->db->where('vr.request_id', $request_id);
        return $this->db->get()->row();
    }

    /**
     * Update request status
     */
    public function update_status($request_id, $status, $catatan = null) {
        $data = array('status_request' => $status);
        if ($catatan) {
            $data['catatan_vendor'] = $catatan;
        }
        
        $this->db->where('request_id', $request_id);
        return $this->db->update('vendor_requests', $data);
    }

    /**
     * Get pending requests count for vendor
     */
    public function get_pending_count($vendor_id) {
        $this->db->where('vendor_id', $vendor_id);
        $this->db->where('status_request', 'menunggu');
        return $this->db->count_all_results('vendor_requests');
    }

    /**
     * Get completed requests for review (customer can review)
     */
    public function get_completed_for_review($user_id) {
        // Get completed requests that haven't been reviewed yet
        $this->db->select('vr.*, v.nama_usaha as vendor_name, v.vendor_id');
        $this->db->from('vendor_requests vr');
        $this->db->join('vendor v', 'vr.vendor_id = v.vendor_id');
        $this->db->where('vr.user_id', $user_id);
        $this->db->where('vr.status_request', 'selesai');
        
        // Exclude requests that already have reviews
        $this->db->where("vr.request_id NOT IN (
            SELECT COALESCE(request_id, 0) FROM review_vendor 
            WHERE user_id = {$user_id} AND request_id IS NOT NULL
        )", NULL, FALSE);
        
        $this->db->order_by('vr.tanggal_request', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get approved requests by event for budget auto-fill
     */
    public function get_approved_by_event($event_id) {
        $this->db->select('vr.*, v.nama_usaha as vendor_name, v.kategori_layanan');
        $this->db->from('vendor_requests vr');
        $this->db->join('vendor v', 'vr.vendor_id = v.vendor_id');
        $this->db->where('vr.event_id', $event_id);
        $this->db->where('vr.status_request', 'disetujui');
        $this->db->order_by('vr.tanggal_request', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get approved requests by user (all events)
     */
    public function get_approved_by_user($user_id) {
        $this->db->select('vr.*, v.nama_usaha as vendor_name, v.kategori_layanan, e.nama_event');
        $this->db->from('vendor_requests vr');
        $this->db->join('vendor v', 'vr.vendor_id = v.vendor_id');
        $this->db->join('event e', 'vr.event_id = e.event_id', 'left');
        $this->db->where('vr.user_id', $user_id);
        $this->db->where('vr.status_request', 'disetujui');
        $this->db->order_by('vr.tanggal_request', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Delete request
     */
    public function delete($request_id) {
        return $this->db->delete('vendor_requests', array('request_id' => $request_id));
    }

    /**
     * Get request statistics for dashboard
     */
    public function get_stats($vendor_id = null, $user_id = null) {
        $stats = array();
        
        if ($vendor_id) {
            // Vendor stats
            $this->db->where('vendor_id', $vendor_id);
            $stats['total'] = $this->db->count_all_results('vendor_requests');
            
            $this->db->where('vendor_id', $vendor_id);
            $this->db->where('status_request', 'menunggu');
            $stats['pending'] = $this->db->count_all_results('vendor_requests');
            
            $this->db->where('vendor_id', $vendor_id);
            $this->db->where('status_request', 'disetujui');
            $stats['approved'] = $this->db->count_all_results('vendor_requests');
            
            $this->db->where('vendor_id', $vendor_id);
            $this->db->where('status_request', 'selesai');
            $stats['completed'] = $this->db->count_all_results('vendor_requests');
        }
        
        if ($user_id) {
            // Customer stats
            $this->db->where('user_id', $user_id);
            $stats['total'] = $this->db->count_all_results('vendor_requests');
            
            $this->db->where('user_id', $user_id);
            $this->db->where('status_request', 'menunggu');
            $stats['pending'] = $this->db->count_all_results('vendor_requests');
            
            $this->db->where('user_id', $user_id);
            $this->db->where('status_request', 'disetujui');
            $stats['approved'] = $this->db->count_all_results('vendor_requests');
        }
        
        return $stats;
    }

    /**
     * Get customer statistics
     */
    public function get_customer_stats($user_id) {
        return $this->get_stats(null, $user_id);
    }

    /**
     * Get requests by customer (alias for get_by_user)
     */
    public function get_by_customer($user_id) {
        return $this->get_by_user($user_id);
    }
}