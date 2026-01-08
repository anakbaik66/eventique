<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Vendor_model');
        $this->load->model('Vendor_request_model');
        $this->load->model('Review_model');
        $this->load->model('Event_model');
    }

    /**
     * Vendor Dashboard
     */
    public function index() {
        $role = get_user_data('peran');
        if ($role != 'vendor') {
            $this->session->set_flashdata('error', 'Halaman ini hanya untuk vendor');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $vendor = $this->Vendor_model->get_by_user($user_id);
        
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Profil vendor tidak ditemukan. Silakan lengkapi profil vendor Anda.');
            redirect('vendor/apply');
            return;
        }

        // Get vendor statistics
        $request_stats = $this->Vendor_request_model->get_stats($vendor->vendor_id);
        $review_stats = $this->Review_model->get_vendor_stats($vendor->vendor_id);
        
        // Get recent requests
        $recent_requests = $this->Vendor_request_model->get_by_vendor($vendor->vendor_id);
        $recent_requests = array_slice($recent_requests, 0, 5); // Latest 5 requests
        
        // Get recent reviews
        $recent_reviews = $this->Review_model->get_by_vendor($vendor->vendor_id);
        $recent_reviews = array_slice($recent_reviews, 0, 5); // Latest 5 reviews
        
        // Get assigned events
        $assigned_events = $this->Vendor_model->get_events($vendor->vendor_id);
        $assigned_events = array_slice($assigned_events, 0, 5); // Latest 5 events

        $data = array(
            'title' => 'Dashboard Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'request_stats' => $request_stats,
            'review_stats' => $review_stats,
            'recent_requests' => $recent_requests,
            'recent_reviews' => $recent_reviews,
            'assigned_events' => $assigned_events
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor Profile Management
     */
    public function profile() {
        $role = get_user_data('peran');
        if ($role != 'vendor') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $vendor = $this->Vendor_model->get_by_user($user_id);

        if (!$vendor) {
            $this->session->set_flashdata('error', 'Profil vendor tidak ditemukan. Silakan ajukan menjadi vendor terlebih dahulu.');
            redirect('vendor/apply');
            return;
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('nama_usaha', 'Nama Usaha', 'required');
            $this->form_validation->set_rules('kontak', 'Kontak', 'required');

            if ($this->form_validation->run() == TRUE) {
                $whatsapp = $this->input->post('whatsapp');
                $kontak = $this->input->post('kontak');
                
                // If WhatsApp is empty, use contact number
                if (empty($whatsapp) && !empty($kontak)) {
                    $whatsapp = $kontak;
                }
                
                // Clean up WhatsApp number format
                if (!empty($whatsapp)) {
                    // Remove spaces, dashes, parentheses
                    $whatsapp = preg_replace('/[\s\-\(\)\+]/', '', $whatsapp);
                    
                    // Convert 0xxx to 62xxx for Indonesian numbers
                    if (substr($whatsapp, 0, 1) === '0' && strlen($whatsapp) >= 10) {
                        $whatsapp = '62' . substr($whatsapp, 1);
                    }
                }
                
                $data = array(
                    'nama_usaha' => $this->input->post('nama_usaha'),
                    'kategori_layanan' => $this->input->post('kategori_layanan'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'harga_minimal' => $this->input->post('harga_minimal') ?: 0,
                    'alamat' => $this->input->post('alamat'),
                    'kontak' => $kontak,
                    'whatsapp' => $whatsapp
                );

                if ($this->Vendor_model->update($vendor->vendor_id, $data)) {
                    $this->session->set_flashdata('success', 'Profil vendor berhasil diperbarui');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui profil');
                }
                redirect('vendor_dashboard/profile');
                return;
            }
        }

        $data = array(
            'title' => 'Profil Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_dashboard/profile', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor Analytics
     */
    public function analytics() {
        $role = get_user_data('peran');
        if ($role != 'vendor') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $vendor = $this->Vendor_model->get_by_user($user_id);
        
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Profil vendor tidak ditemukan');
            redirect('vendor/apply');
            return;
        }

        // Get detailed analytics
        $request_stats = $this->Vendor_request_model->get_stats($vendor->vendor_id);
        $review_stats = $this->Review_model->get_vendor_stats($vendor->vendor_id);
        
        // Get monthly request trends (last 6 months)
        $monthly_requests = array();
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $this->db->where('vendor_id', $vendor->vendor_id);
            $this->db->where('DATE_FORMAT(tanggal_request, "%Y-%m")', $month);
            $count = $this->db->count_all_results('vendor_requests');
            $monthly_requests[] = array(
                'month' => date('M Y', strtotime("-$i months")),
                'count' => $count
            );
        }

        $data = array(
            'title' => 'Analytics Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'request_stats' => $request_stats,
            'review_stats' => $review_stats,
            'monthly_requests' => $monthly_requests
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_dashboard/analytics', $data);
        $this->load->view('templates/footer');
    }
}