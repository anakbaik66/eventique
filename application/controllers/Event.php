<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Event_model');
        $this->load->model('Event_vendor_model');
        $this->load->model('Vendor_model');
        $this->load->model('Budget_model');
        $this->load->model('Tema_model');
    }

    /**
     * Event list and management
     */
    public function index() {
        $user_id = get_user_id();
        
        $data = array(
            'title' => 'Manajemen Event - Eventique',
            'user' => get_user_data(),
            'events' => $this->Event_model->get_by_user($user_id),
            'temas' => $this->Tema_model->get_all()
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('event/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Create event
     */
    public function create() {
        if ($this->input->method() == 'post') {
            $role = get_user_data('peran');
            if (!in_array($role, array('user', 'admin'))) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk membuat event');
                redirect('event');
                return;
            }
            $this->form_validation->set_rules('nama_event', 'Nama Event', 'required');
            $this->form_validation->set_rules('tanggal_event', 'Tanggal Event', 'required');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'user_id' => get_user_id(),
                    'nama_event' => $this->input->post('nama_event'),
                    'tanggal_event' => $this->input->post('tanggal_event'),
                    'tema_id' => $this->input->post('tema_id') ?: NULL,
                    'tema_terpilih' => $this->input->post('tema_terpilih'),
                    'lokasi_event' => $this->input->post('lokasi_event'),
                    'deskripsi_event' => $this->input->post('deskripsi_event'),
                    'status_event' => 'draft',
                    'total_anggaran' => $this->input->post('total_anggaran') ?: 0
                );

                if ($this->Event_model->create($data)) {
                    $this->session->set_flashdata('success', 'Event berhasil dibuat!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal membuat event');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }
        
        redirect('event');
    }

    /**
     * Edit event form
     */
    public function edit($event_id) {
        $role = get_user_data('peran');
        if (!in_array($role, array('user', 'admin'))) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk mengedit event');
            redirect('event');
            return;
        }

        $user_id = get_user_id();
        $event = $this->Event_model->get_by_id($event_id, $user_id);
        
        if (!$event) {
            $this->session->set_flashdata('error', 'Event tidak ditemukan atau Anda tidak memiliki akses');
            redirect('event');
            return;
        }

        $data = array(
            'title' => 'Edit Event - Eventique',
            'user' => get_user_data(),
            'event' => $event,
            'temas' => $this->Tema_model->get_all()
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('event/edit', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Update event
     */
    public function update($event_id) {
        if ($this->input->method() == 'post') {
            $role = get_user_data('peran');
            if (!in_array($role, array('user', 'admin'))) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk mengubah event');
                redirect('event');
                return;
            }
            
            $user_id = get_user_id();
            
            // Validate that user owns this event
            $event = $this->Event_model->get_by_id($event_id, $user_id);
            if (!$event) {
                $this->session->set_flashdata('error', 'Event tidak ditemukan atau Anda tidak memiliki akses');
                redirect('event');
                return;
            }
            
            $this->form_validation->set_rules('nama_event', 'Nama Event', 'required');
            $this->form_validation->set_rules('tanggal_event', 'Tanggal Event', 'required');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'nama_event' => $this->input->post('nama_event'),
                    'tanggal_event' => $this->input->post('tanggal_event'),
                    'tema_id' => $this->input->post('tema_id') ?: NULL,
                    'tema_terpilih' => $this->input->post('tema_terpilih'),
                    'lokasi_event' => $this->input->post('lokasi_event'),
                    'deskripsi_event' => $this->input->post('deskripsi_event'),
                    'total_anggaran' => $this->input->post('total_anggaran') ?: 0
                );
                
                if ($this->Event_model->update($event_id, $user_id, $data)) {
                    $this->session->set_flashdata('success', 'Event berhasil diperbarui');
                    redirect('event/edit/' . $event_id);
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui event');
                    redirect('event/edit/' . $event_id);
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
                redirect('event/edit/' . $event_id);
            }
        } else {
            redirect('event');
        }
    }

    /**
     * Update status event
     */
    public function update_status($event_id) {
        $role = get_user_data('peran');
        if (!in_array($role, array('user', 'admin'))) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk mengubah status');
            redirect('event');
            return;
        }
        
        $user_id = get_user_id();
        $status = $this->input->post('status_event');
        
        // Validate that user owns this event
        $event = $this->Event_model->get_by_id($event_id, $user_id);
        if (!$event) {
            $this->session->set_flashdata('error', 'Event tidak ditemukan atau Anda tidak memiliki akses');
            redirect('event');
            return;
        }
        
        if (in_array($status, array('draft', 'aktif', 'selesai'))) {
            if ($this->Event_model->update_status($event_id, $user_id, $status)) {
                $this->session->set_flashdata('success', 'Status event berhasil diperbarui');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui status');
            }
        } else {
            $this->session->set_flashdata('error', 'Status tidak valid');
        }
        
        // Check if request came from edit page
        $referer = $this->input->server('HTTP_REFERER');
        if (strpos($referer, 'event/edit') !== false) {
            redirect('event/edit/' . $event_id);
        } else {
            redirect('event');
        }
    }

    /**
     * Delete event
     */
    public function delete($event_id) {
        $role = get_user_data('peran');
        if (!in_array($role, array('user', 'admin'))) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk menghapus event');
            redirect('event');
            return;
        }

        if ($this->Event_model->delete($event_id, get_user_id())) {
            $this->session->set_flashdata('success', 'Event berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus event');
        }
        
        redirect('event');
    }

    /**
     * Get budget summary (AJAX)
     */
    public function budget_summary($event_id) {
        $summary = $this->Event_model->get_budget_summary($event_id);
        
        if ($summary) {
            // Get available vendors
            $available_vendors = $this->Vendor_model->get_available_by_budget(
                $summary['sisa_anggaran'],
                $event_id
            );
            $summary['vendor_tersedia'] = $available_vendors;
            
            // Get budget details
            $summary['budget_items'] = $this->Budget_model->get_by_event($event_id);
            
            // Get distinct categories for this event to populate category dropdown
            $categories = $this->Budget_model->get_categories_by_event($event_id);
            // fallback default categories if none exist yet
            if (empty($categories)) {
                $categories = array('Dekorasi','Catering','Dokumentasi','Entertainment','Sound System','Transport','Lainnya');
            }
            $summary['categories'] = $categories;
        }
        
        header('Content-Type: application/json');
        echo json_encode($summary);
    }

    /**
     * Get vendors in event (AJAX)
     */
    public function vendors($event_id) {
        $vendors = $this->Event_vendor_model->get_by_event($event_id);
        
        header('Content-Type: application/json');
        echo json_encode($vendors);
    }

    /**
     * Add budget item
     */
    public function add_budget() {
        if ($this->input->method() == 'post') {
            $data = array(
                'event_id' => $this->input->post('event_id'),
                'kategori_pengeluaran' => $this->input->post('kategori_pengeluaran'),
                'detail_pengeluaran' => $this->input->post('detail_pengeluaran'),
                'estimasi_biaya' => $this->input->post('estimasi_biaya') ?: 0,
                'realisasi_biaya' => $this->input->post('realisasi_biaya') ?: 0
            );

            if ($this->Budget_model->create($data)) {
                $this->session->set_flashdata('success', 'Budget item berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan budget item');
            }
        }
        
        redirect('event');
    }

    /**
     * Get budget items (AJAX)
     */
    public function budget_items($event_id) {
        $items = $this->Budget_model->get_by_event($event_id);
        
        header('Content-Type: application/json');
        echo json_encode($items);
    }
}
