<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checklist extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Checklist_model');
        $this->load->model('Event_model');
    }

    /**
     * Checklist view
     */
    public function index() {
        $user_id = get_user_id();
        
        $data = array(
            'title' => 'Checklist Event - Eventique',
            'user' => get_user_data(),
            'events' => $this->Event_model->get_by_user($user_id)
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('checklist/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Get checklist by event (AJAX)
     */
    public function get_by_event($event_id) {
        $checklist = $this->Checklist_model->get_by_event($event_id);
        
        header('Content-Type: application/json');
        echo json_encode($checklist);
    }

    /**
     * Update checklist status (AJAX)
     */
    public function update_status($checklist_id) {
        $role = get_user_data('peran');
        if (!in_array($role, array('user', 'admin'))) {
            header('Content-Type: application/json');
            echo json_encode(array('success' => false, 'message' => 'Anda tidak memiliki izin'));
            return;
        }

        $status = $this->input->post('status');
        
        if (!in_array($status, array('belum', 'selesai'))) {
            header('Content-Type: application/json');
            echo json_encode(array('success' => false, 'message' => "Status harus 'belum' atau 'selesai'"));
            return;
        }
        
        if ($this->Checklist_model->update_status($checklist_id, $status)) {
            header('Content-Type: application/json');
            echo json_encode(array('success' => true, 'message' => 'Status berhasil diperbarui'));
        } else {
            header('Content-Type: application/json');
            echo json_encode(array('success' => false, 'message' => 'Gagal memperbarui status'));
        }
    }

    /**
     * Mark checklist as done (POST)
     */
    public function mark_done($checklist_id) {
        $role = get_user_data('peran');
            $role = get_user_data('peran');

            // Allow user/admin as before
            if ($role == 'user' || $role == 'admin') {
                $ok = $this->Checklist_model->update_status($checklist_id, 'selesai');
            } elseif ($role == 'vendor') {
                // Verify that this checklist belongs to an event where current user is the assigned vendor
                $user_id = get_user_id();
                $vendor = $this->db->get_where('vendor', array('user_id' => $user_id))->row();
                $ok = false;
                if ($vendor) {
                    $check = $this->db->get_where('checklist', array('checklist_id' => $checklist_id))->row();
                    if ($check) {
                        $ev = $this->db->get_where('event_vendor', array('event_id' => $check->event_id, 'vendor_id' => $vendor->vendor_id))->row();
                        if ($ev) {
                            $ok = $this->Checklist_model->update_status($checklist_id, 'selesai');
                        }
                    }
                }
            } else {
                $ok = false;
            }

            if ($ok) {
                $this->session->set_flashdata('success', 'Checklist ditandai selesai');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui checklist atau akses ditolak');
            }

            redirect('checklist');
    }

    /**
     * Create new checklist item
     */
    public function create() {
        if ($this->input->method() == 'post') {
            $role = get_user_data('peran');
            if (!in_array($role, array('user', 'admin'))) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk menambah checklist');
                redirect('checklist');
                return;
            }
            $data = array(
                'event_id' => $this->input->post('event_id'),
                'deskripsi_tugas' => $this->input->post('deskripsi_tugas'),
                'deadline' => $this->input->post('deadline') ?: NULL,
                'status' => 'belum'
            );

            if ($this->Checklist_model->create($data)) {
                $this->session->set_flashdata('success', 'Checklist berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan checklist');
            }
        }
        
        redirect('checklist');
    }
}
