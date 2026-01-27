<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Vendor_model');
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

        // Vendor statistics - requests and reviews feature removed
        $request_stats = array('total' => 0, 'pending' => 0, 'approved' => 0, 'completed' => 0);
        $review_stats = array('total_reviews' => 0, 'avg_rating' => 0, 'rating_1' => 0, 'rating_2' => 0, 'rating_3' => 0, 'rating_4' => 0, 'rating_5' => 0);
        
        // Get recent requests - feature removed
        $recent_requests = array();
        
        // Get recent reviews - feature removed
        $recent_reviews = array();
        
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
            $this->form_validation->set_rules('no_hp', 'No HP', 'required');

            if ($this->form_validation->run() == TRUE) {
                $no_whatsapp = $this->input->post('no_whatsapp');
                $no_hp = $this->input->post('no_hp');
                
                // If WhatsApp is empty, use HP number
                if (empty($no_whatsapp) && !empty($no_hp)) {
                    $no_whatsapp = $no_hp;
                }
                
                // Clean up WhatsApp number format
                if (!empty($no_whatsapp)) {
                    // Remove spaces, dashes, parentheses
                    $no_whatsapp = preg_replace('/[\s\-\(\)\+]/', '', $no_whatsapp);
                    
                    // Convert 0xxx to 62xxx for Indonesian numbers
                    if (substr($no_whatsapp, 0, 1) === '0' && strlen($no_whatsapp) >= 10) {
                        $no_whatsapp = '62' . substr($no_whatsapp, 1);
                    }
                }
                
                $data = array(
                    'nama_usaha' => $this->input->post('nama_usaha'),
                    'kategori' => $this->input->post('kategori'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'alamat' => $this->input->post('alamat'),
                    'no_hp' => $no_hp,
                    'no_whatsapp' => $no_whatsapp,
                    'email' => $this->input->post('email')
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

        // Get detailed analytics - requests feature removed
        // Get detailed analytics - requests and reviews feature removed
        $request_stats = array('total' => 0, 'pending' => 0, 'approved' => 0, 'completed' => 0);
        $review_stats = array('total_reviews' => 0, 'avg_rating' => 0, 'rating_1' => 0, 'rating_2' => 0, 'rating_3' => 0, 'rating_4' => 0, 'rating_5' => 0);
        
        // NOTE: Vendor requests removed in non-payment revision
        // Monthly request trends no longer applicable
        $monthly_requests = array();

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