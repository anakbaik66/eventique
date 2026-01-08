<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checklist_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get checklist by event
     */
    public function get_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        $this->db->order_by('checklist_id', 'ASC');
        return $this->db->get('checklist')->result();
    }

    /**
     * Get single checklist item
     */
    public function get_by_id($checklist_id) {
        return $this->db->get_where('checklist', array('checklist_id' => $checklist_id))->row();
    }

    /**
     * Create single checklist item
     */
    public function create($data) {
        $this->db->insert('checklist', $data);
        return $this->db->insert_id();
    }

    /**
     * Create batch checklist items
     */
    public function create_batch($items) {
        return $this->db->insert_batch('checklist', $items);
    }

    /**
     * Update checklist status
     */
    public function update_status($checklist_id, $status) {
        $this->db->where('checklist_id', $checklist_id);
        return $this->db->update('checklist', array('status' => $status));
    }

    /**
     * Delete checklist item
     */
    public function delete($checklist_id) {
        return $this->db->delete('checklist', array('checklist_id' => $checklist_id));
    }

    /**
     * Get progress stats for event
     */
    public function get_progress($event_id) {
        $all = $this->get_by_event($event_id);
        $total = count($all);
        $done = 0;
        
        foreach ($all as $item) {
            if ($item->status == 'selesai') {
                $done++;
            }
        }
        
        return array(
            'total' => $total,
            'done' => $done,
            'pending' => $total - $done,
            'percentage' => $total > 0 ? round(($done / $total) * 100) : 0
        );
    }
}
