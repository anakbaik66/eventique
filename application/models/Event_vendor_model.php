<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_vendor_model extends CI_Model {

    // Checklist templates by vendor role
    private $checklist_templates = array(
        'Dekorasi' => array(
            'Survey lokasi',
            'Desain dekorasi disetujui',
            'Instalasi dekorasi',
            'Pembongkaran dekorasi'
        ),
        'Catering' => array(
            'Finalisasi menu',
            'Uji rasa',
            'Persiapan bahan',
            'Penyajian makanan'
        ),
        'Dokumentasi' => array(
            'Brief fotografer',
            'Pengambilan foto',
            'Editing foto',
            'Serah terima dokumentasi'
        )
    );

    public function __construct() {
        parent::__construct();
        $this->load->model('Checklist_model');
    }

    /**
     * Add vendor to event
     */
    public function add_vendor($data) {
        $this->db->insert('event_vendor', $data);
        $event_vendor_id = $this->db->insert_id();

        // Auto-generate checklist based on vendor role
        if (isset($data['peran_vendor']) && isset($this->checklist_templates[$data['peran_vendor']])) {
            $tasks = $this->checklist_templates[$data['peran_vendor']];
            $checklist_items = array();
            
            foreach ($tasks as $task) {
                $checklist_items[] = array(
                    'event_id' => $data['event_id'],
                    'deskripsi_tugas' => $task,
                    'status' => 'belum'
                );
            }
            
            if (!empty($checklist_items)) {
                $this->Checklist_model->create_batch($checklist_items);
            }
        }

        return $event_vendor_id;
    }

    /**
     * Get vendors in an event
     */
    public function get_by_event($event_id) {
        $this->db->select('ev.event_vendor_id, v.vendor_id, v.nama_usaha, v.kategori_layanan, v.harga_minimal, ev.peran_vendor');
        $this->db->from('event_vendor ev');
        $this->db->join('vendor v', 'ev.vendor_id = v.vendor_id');
        $this->db->where('ev.event_id', $event_id);
        return $this->db->get()->result();
    }

    /**
     * Remove vendor from event
     */
    public function remove($event_vendor_id) {
        return $this->db->delete('event_vendor', array('event_vendor_id' => $event_vendor_id));
    }

    /**
     * Check if vendor already in event
     */
    public function vendor_exists_in_event($event_id, $vendor_id) {
        $result = $this->db->get_where('event_vendor', array(
            'event_id' => $event_id,
            'vendor_id' => $vendor_id
        ))->row();
        return $result ? TRUE : FALSE;
    }

    /**
     * Get vendor-event assignment
     */
    public function get_vendor_event($vendor_id, $event_id) {
        return $this->db->get_where('event_vendor', array(
            'vendor_id' => $vendor_id,
            'event_id' => $event_id
        ))->row();
    }
}
