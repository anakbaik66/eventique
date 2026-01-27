<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_vendor_model extends CI_Model {

    // Checklist templates by vendor role with more specific tasks
    private $checklist_templates = array(
        'Dekorasi' => array(
            'Survey lokasi dan pengukuran area',
            'Konsultasi tema dan konsep dekorasi',
            'Persetujuan desain dan mockup dekorasi',
            'Persiapan material dan properti dekorasi',
            'Instalasi dekorasi H-1 atau H-0',
            'Maintenance dekorasi selama acara',
            'Pembongkaran dan cleanup dekorasi'
        ),
        'Catering' => array(
            'Konsultasi menu dan dietary requirements',
            'Finalisasi menu dan jumlah porsi',
            'Uji rasa dan approval menu',
            'Persiapan bahan dan ingredient',
            'Setup area catering dan peralatan',
            'Penyajian makanan sesuai timeline',
            'Cleanup area catering'
        ),
        'Dokumentasi' => array(
            'Brief session dengan klien',
            'Survey lokasi dan lighting check',
            'Persiapan equipment dan backup',
            'Pengambilan foto pre-event',
            'Dokumentasi acara utama',
            'Editing dan post-processing',
            'Serah terima hasil dokumentasi'
        ),
        'Fotografi' => array(
            'Konsultasi konsep dan style foto',
            'Location scouting dan lighting test',
            'Persiapan equipment dan props',
            'Pre-wedding atau pre-event shoot',
            'Dokumentasi acara utama',
            'Editing dan retouching foto',
            'Delivery hasil foto final'
        ),
        'MC acara kecil' => array(
            'Briefing rundown dan timeline acara',
            'Persiapan script dan materi MC',
            'Koordinasi dengan vendor lain',
            'Sound check dan mic test',
            'Memandu jalannya acara',
            'Koordinasi timing dengan vendor',
            'Closing dan wrap up acara'
        ),
        'Catering ringan' => array(
            'Konsultasi menu snack dan minuman',
            'Finalisasi jumlah dan variasi menu',
            'Persiapan packaging dan presentation',
            'Setup area serving',
            'Penyajian sesuai timeline',
            'Maintenance dan refill selama acara',
            'Cleanup dan packing sisa'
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

        // Auto-generate checklist based on vendor role (avoid duplicates)
        if (isset($data['peran_vendor']) && isset($this->checklist_templates[$data['peran_vendor']])) {
            $tasks = $this->checklist_templates[$data['peran_vendor']];
            $checklist_items = array();
            
            // Check existing checklist items to avoid duplicates
            $existing_tasks = $this->db->select('deskripsi_tugas')
                                      ->where('event_id', $data['event_id'])
                                      ->get('checklist')
                                      ->result_array();
            
            $existing_descriptions = array_column($existing_tasks, 'deskripsi_tugas');
            
            foreach ($tasks as $task) {
                // Only add if task doesn't already exist
                if (!in_array($task, $existing_descriptions)) {
                    $checklist_items[] = array(
                        'event_id' => $data['event_id'],
                        'deskripsi_tugas' => $task,
                        'status' => 'belum'
                    );
                }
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
        $this->db->select('ev.event_vendor_id, v.vendor_id, v.nama_usaha, v.kategori, ev.peran_vendor');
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
