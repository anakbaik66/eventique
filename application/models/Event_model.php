<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get events by user
     */
    public function get_by_user($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('tanggal_event', 'DESC');
        return $this->db->get('event')->result();
    }

    /**
     * Get single event
     */
    public function get_by_id($event_id, $user_id = null) {
        $this->db->where('event_id', $event_id);
        if ($user_id !== null) {
            $this->db->where('user_id', $user_id);
        }
        return $this->db->get('event')->row();
    }

    /**
     * Get event with tema info
     */
    public function get_with_tema($event_id) {
        $this->db->select('e.*, t.nama_tema, t.kategori as tema_kategori');
        $this->db->from('event e');
        $this->db->join('tema t', 'e.tema_id = t.tema_id', 'left');
        $this->db->where('e.event_id', $event_id);
        return $this->db->get()->row();
    }

    /**
     * Create event
     */
    public function create($data) {
        $this->db->insert('event', $data);
        return $this->db->insert_id();
    }

    /**
     * Update event
     */
    public function update($event_id, $user_id, $data) {
        $this->db->where('event_id', $event_id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('event', $data);
    }

    /**
     * Update tema
     */
    public function update_tema($event_id, $user_id, $tema) {
        return $this->update($event_id, $user_id, array('tema_terpilih' => $tema));
    }

    /**
     * Update status event
     */
    public function update_status($event_id, $user_id, $status) {
        return $this->update($event_id, $user_id, array('status_event' => $status));
    }

    /**
     * Delete event
     */
    public function delete($event_id, $user_id) {
        $this->db->where('event_id', $event_id);
        $this->db->where('user_id', $user_id);
        return $this->db->delete('event');
    }

    /**
     * Get budget summary (from budget table + vendor costs)
     */
    public function get_budget_summary($event_id) {
        // Get event total budget
        $event = $this->get_by_id($event_id);
        if (!$event) {
            return FALSE;
        }

        // Calculate used budget from event_vendor
        $this->db->select('IFNULL(SUM(v.harga_minimal), 0) as vendor_cost');
        $this->db->from('event_vendor ev');
        $this->db->join('vendor v', 'ev.vendor_id = v.vendor_id');
        $this->db->where('ev.event_id', $event_id);
        $vendor_result = $this->db->get()->row();
        $vendor_cost = $vendor_result ? $vendor_result->vendor_cost : 0;

        // Calculate used budget from budget table (realisasi)
        $this->db->select('IFNULL(SUM(realisasi_biaya), 0) as budget_realisasi, IFNULL(SUM(estimasi_biaya), 0) as budget_estimasi');
        $this->db->from('budget');
        $this->db->where('event_id', $event_id);
        $budget_result = $this->db->get()->row();
        $budget_realisasi = $budget_result ? $budget_result->budget_realisasi : 0;
        $budget_estimasi = $budget_result ? $budget_result->budget_estimasi : 0;

        $total_terpakai = $vendor_cost + $budget_realisasi;

        return array(
            'total_anggaran' => $event->total_anggaran,
            'total_terpakai' => $total_terpakai,
            'sisa_anggaran' => $event->total_anggaran - $total_terpakai,
            'vendor_cost' => $vendor_cost,
            'budget_estimasi' => $budget_estimasi,
            'budget_realisasi' => $budget_realisasi
        );
    }
}
