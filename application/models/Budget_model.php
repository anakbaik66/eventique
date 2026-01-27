<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Budget_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get budget items by event
     */
    public function get_by_event($event_id) {
        // Budget table doesn't have vendor_id according to schema, so we don't join with vendor
        $this->db->select('budget.*, "" as vendor_name, "" as vendor_kategori');
        $this->db->from('budget');
        $this->db->where('event_id', $event_id);
        $this->db->order_by('budget_id', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get single budget item
     */
    public function get_by_id($budget_id) {
        return $this->db->get_where('budget', array('budget_id' => $budget_id))->row();
    }

    /**
     * Create budget item
     */
    public function create($data) {
        $this->db->insert('budget', $data);
        return $this->db->insert_id();
    }

    /**
     * Update budget item
     */
    public function update($budget_id, $data) {
        $this->db->where('budget_id', $budget_id);
        return $this->db->update('budget', $data);
    }

    /**
     * Delete budget item
     */
    public function delete($budget_id) {
        return $this->db->delete('budget', array('budget_id' => $budget_id));
    }

    /**
     * Check if budget item exists for specific vendor and service
     */
    public function get_by_vendor_request($event_id, $vendor_id, $layanan) {
        $this->db->where('event_id', $event_id);
        $this->db->like('nama_item', $layanan);
        return $this->db->get('budget')->row();
    }

    /**
     * Get budget summary for event
     */
    public function get_summary($event_id) {
        $this->db->select('
            IFNULL(SUM(estimasi_biaya), 0) as total_estimasi,
            IFNULL(SUM(biaya_aktual), 0) as total_realisasi
        ');
        $this->db->from('budget');
        $this->db->where('event_id', $event_id);
        return $this->db->get()->row();
    }

    /**
     * Get budget by category
     */
    public function get_by_category($event_id, $kategori) {
        $this->db->where('event_id', $event_id);
        $this->db->where('kategori', $kategori);
        return $this->db->get('budget')->result();
    }

    /**
     * Get distinct categories used in an event's budget
     */
    public function get_categories_by_event($event_id) {
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->from('budget');
        $this->db->where('event_id', $event_id);
        $this->db->order_by('kategori', 'ASC');
        $rows = $this->db->get()->result();
        $cats = array();
        foreach ($rows as $r) {
            if (!empty($r->kategori)) $cats[] = $r->kategori;
        }
        return $cats;
    }
}
