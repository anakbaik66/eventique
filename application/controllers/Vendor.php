<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Vendor_model');
        $this->load->model('Event_model');
        $this->load->model('Event_vendor_model');
    }

    /**
     * Vendor list and management
     */
    public function index() {
        $role = get_user_data('peran');
        
        // Only customers can access this page to search vendors
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Halaman ini hanya untuk customer');
            redirect('dashboard');
            return;
        }
        
        $user_id = get_user_id();
        $kategori = $this->input->get('kategori');

        // For the vendor selection dropdown we want all verified vendors
        $vendors_for_select = $this->Vendor_model->get_verified();

        // For the displayed vendor list allow filtering by kategori
        if (!empty($kategori)) {
            $vendor_list = $this->Vendor_model->get_by_category($kategori);
        } else {
            $vendor_list = $this->Vendor_model->get_verified();
        }

        // Get vendors already chosen by this user (linked to their events)
        $chosen_vendors = $this->db->select('vendor_id')
                                   ->from('event_vendor ev')
                                   ->join('event e', 'ev.event_id = e.event_id')
                                   ->where('e.user_id', $user_id)
                                   ->get()->result();
        $chosen_vendor_ids = array_column($chosen_vendors, 'vendor_id');

        $data = array(
            'title' => 'Vendor - Eventique',
            'user' => get_user_data(),
            'vendors' => $vendors_for_select,
            'vendor_list' => $vendor_list,
            'events' => $this->Event_model->get_by_user($user_id),
            'selected_kategori' => $kategori,
            'chosen_vendor_ids' => $chosen_vendor_ids
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('vendor/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor application form (for regular users)
     */
    public function apply() {
        $user_id = get_user_id();
        $role = get_user_data('peran');

        // Admin tidak perlu mendaftar sebagai vendor
        if ($role == 'admin') {
            $this->session->set_flashdata('error', 'Admin tidak perlu mendaftar sebagai vendor');
            redirect('admin');
            return;
        }

        // Check if user already has pending application
        $existing = $this->db->where('user_id', $user_id)->get('vendor')->row();
        if ($existing) {
            if ($existing->status_verifikasi == 'menunggu') {
                $this->session->set_flashdata('info', 'Permohonan Anda masih dalam proses verifikasi admin');
            } elseif ($existing->status_verifikasi == 'ditolak') {
                $this->session->set_flashdata('warning', 'Permohonan sebelumnya ditolak. Anda dapat mengajukan ulang dengan memperbaiki data.');
            } elseif ($existing->status_verifikasi == 'terverifikasi' && $role == 'vendor') {
                // User is already verified vendor, redirect to their profile
                redirect('vendor_dashboard/profile');
                return;
            }
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('nama_usaha', 'Nama Usaha', 'required');
            $this->form_validation->set_rules('kategori', 'Kategori', 'required');

            if ($this->form_validation->run() == TRUE) {
                // Delete existing application if any
                if ($existing) {
                    $this->db->where('user_id', $user_id)->delete('vendor');
                }

                $data = array(
                    'user_id' => $user_id,
                    'nama_usaha' => $this->input->post('nama_usaha'),
                    'kategori' => $this->input->post('kategori'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'alamat' => $this->input->post('alamat'),
                    'no_hp' => $this->input->post('no_hp'),
                    'no_whatsapp' => $this->input->post('no_whatsapp'),
                    'email' => $this->input->post('email'),
                    'status_verifikasi' => 'menunggu'
                );

                if ($this->Vendor_model->create($data)) {
                    $this->session->set_flashdata('success', 'Permohonan vendor berhasil dikirim! Tunggu verifikasi dari admin.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengirim permohonan');
                }
                redirect('dashboard');
                return;
            }
        }

        $data = array(
            'title' => 'Ajukan Jadi Vendor - Eventique',
            'user' => get_user_data(),
            'existing' => $existing
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor/apply', $data);
        $this->load->view('templates/footer');
    }

    /**
     * List pending vendor applications (admin only)
     */
    public function pending() {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('vendor');
            return;
        }

        $this->db->where('status_verifikasi', 'menunggu');
        $pending = $this->db->get('vendor')->result();

        $data = array(
            'title' => 'Permohonan Vendor - Eventique',
            'user' => get_user_data(),
            'pending' => $pending
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor/pending', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Approve a pending vendor (admin)
     */
    public function approve($vendor_id) {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('vendor');
            return;
        }

        $vendor = $this->Vendor_model->get_by_id($vendor_id);
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Vendor tidak ditemukan');
            redirect('vendor/pending');
            return;
        }

        if ($this->Vendor_model->update($vendor_id, array('status_verifikasi' => 'terverifikasi'))) {
            // Promote linked user to role 'vendor'
            if (!empty($vendor->user_id)) {
                $this->db->where('user_id', $vendor->user_id)->update('users', array('peran' => 'vendor'));
                $this->db->where('user_id', $vendor->user_id)->update('user', array('peran' => 'vendor'));
            }
            $this->session->set_flashdata('success', 'Vendor disetujui');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui vendor');
        }
        redirect('vendor/pending');
    }

    /**
     * Reject a pending vendor (admin)
     */
    public function reject($vendor_id) {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('vendor');
            return;
        }

        if ($this->Vendor_model->update($vendor_id, array('status_verifikasi' => 'ditolak'))) {
            $this->session->set_flashdata('success', 'Vendor ditolak');
        } else {
            $this->session->set_flashdata('error', 'Gagal menolak vendor');
        }
        redirect('vendor/pending');
    }

    /**
     * Create vendor
     */
    public function create() {
        if ($this->input->method() == 'post') {
            $role = get_user_data('peran');
            if (!in_array($role, array('vendor', 'admin'))) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk menambah vendor');
                redirect('vendor');
                return;
            }
            $this->form_validation->set_rules('nama_usaha', 'Nama Usaha', 'required');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'nama_usaha' => $this->input->post('nama_usaha'),
                    'kategori' => $this->input->post('kategori'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'alamat' => $this->input->post('alamat'),
                    'no_hp' => $this->input->post('no_hp'),
                    'no_whatsapp' => $this->input->post('no_whatsapp'),
                    'email' => $this->input->post('email'),
                    'status_verifikasi' => 'terverifikasi'
                );

                if ($this->Vendor_model->create($data)) {
                    $this->session->set_flashdata('success', 'Vendor berhasil ditambahkan!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan vendor');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }
        
        redirect('vendor');
    }

    /**
     * Add vendor to event (WITH automatic budget deduction)
     */
    public function add_to_event() {
        if ($this->input->method() == 'post') {
            $role = get_user_data('peran');
            if (!in_array($role, array('user', 'admin'))) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk menautkan vendor ke event');
                redirect('vendor');
                return;
            }

            $event_id = $this->input->post('event_id');
            $vendor_id = $this->input->post('vendor_id');
            $peran_vendor = $this->input->post('peran_vendor');

            if (!$event_id || !$vendor_id) {
                $this->session->set_flashdata('error', 'Pilih event dan vendor terlebih dahulu');
                redirect('vendor');
                return;
            }

            // Check if already added
            if ($this->Event_vendor_model->vendor_exists_in_event($event_id, $vendor_id)) {
                $this->session->set_flashdata('error', 'Vendor sudah ada di event ini');
                redirect('vendor');
                return;
            }

            // Get vendor info for pricing
            $vendor = $this->Vendor_model->get_by_id($vendor_id);
            if (!$vendor) {
                $this->session->set_flashdata('error', 'Vendor tidak ditemukan');
                redirect('vendor');
                return;
            }

            $data = array(
                'event_id' => $event_id,
                'vendor_id' => $vendor_id,
                'peran_vendor' => $peran_vendor
            );

            if ($this->Event_vendor_model->add_vendor($data)) {
                $this->session->set_flashdata('success', 
                    "Vendor {$vendor->nama_usaha} berhasil ditambahkan ke event! " .
                    "Vendor akan membantu dalam perencanaan event Anda."
                );
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan vendor ke event');
            }
        }
        
        redirect('vendor');
    }

    /**
     * Remove vendor from event (WITH budget adjustment)
     */
    public function remove_from_event($event_vendor_id) {
        $role = get_user_data('peran');
        if (!in_array($role, array('user', 'admin'))) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk melepas vendor dari event');
            redirect('vendor');
            return;
        }

        if ($this->Event_vendor_model->remove($event_vendor_id)) {
            $this->session->set_flashdata('success', 'Vendor berhasil dilepas dari event.');
        } else {
            $this->session->set_flashdata('error', 'Gagal melepas vendor dari event');
        }
        
        redirect('vendor');
    }

    /**
     * Get vendors by event (AJAX)
     */
    public function get_by_event($event_id) {
        $vendors = $this->Event_vendor_model->get_by_event($event_id);
        
        header('Content-Type: application/json');
        echo json_encode($vendors);
    }

    /**
     * Get all vendors (AJAX)
     */
    public function get_all() {
        $vendors = $this->Vendor_model->get_all();
        
        header('Content-Type: application/json');
        echo json_encode($vendors);
    }
}
