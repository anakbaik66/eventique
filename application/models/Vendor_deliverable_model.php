<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_deliverable_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Ensure table exists
    private function ensure_table() {
        $sql = "CREATE TABLE IF NOT EXISTS vendor_deliverable (
            id INT AUTO_INCREMENT PRIMARY KEY,
            vendor_id INT NOT NULL,
            event_id INT NOT NULL,
            filename VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql);
    }

    public function create($data) {
        $this->ensure_table();
        $this->db->insert('vendor_deliverable', $data);
        return $this->db->insert_id();
    }

    public function get_by_vendor($vendor_id) {
        $this->ensure_table();
        return $this->db->get_where('vendor_deliverable', array('vendor_id' => $vendor_id))->result();
    }

    public function get_by_event_vendor($event_id, $vendor_id) {
        $this->ensure_table();
        return $this->db->get_where('vendor_deliverable', array('event_id' => $event_id, 'vendor_id' => $vendor_id))->result();
    }
}
