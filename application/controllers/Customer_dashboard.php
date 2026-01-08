<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        
        // Only customers can access this controller
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Halaman ini hanya untuk customer');
            redirect('dashboard');
            return;
        }
        
        $this->load->model('Event_model');
        $this->load->model('Checklist_model');
        $this->load->model('Vendor_request_model');
        $this->load->model('Review_model');
    }

    /**
     * Customer Dashboard
     */
    public function index() {
        $user_id = get_user_id();
        
        // Get user's events
        $events = $this->Event_model->get_by_user($user_id);
        
        // Get stats
        $total_events = count($events);
        $upcoming_events = 0;
        $total_checklist_done = 0;
        $total_checklist = 0;
        
        foreach ($events as $event) {
            // Count upcoming events
            if (strtotime($event->tanggal_event) >= strtotime(date('Y-m-d'))) {
                $upcoming_events++;
            }
            
            // Get checklist progress
            $progress = $this->Checklist_model->get_progress($event->event_id);
            $total_checklist += $progress['total'];
            $total_checklist_done += $progress['done'];
        }

        // Get vendor request stats
        $request_stats = $this->Vendor_request_model->get_customer_stats($user_id);
        
        // Get recent vendor requests
        $recent_requests = $this->Vendor_request_model->get_by_customer($user_id);
        $recent_requests = array_slice($recent_requests, 0, 5); // Latest 5 requests
        
        // Get recent reviews
        $recent_reviews = $this->Review_model->get_by_customer($user_id);
        $recent_reviews = array_slice($recent_reviews, 0, 3); // Latest 3 reviews
        
        $data = array(
            'title' => 'Dashboard Customer - Eventique',
            'user' => get_user_data(),
            'events' => $events,
            'stats' => array(
                'total_events' => $total_events,
                'upcoming_events' => $upcoming_events,
                'total_checklist' => $total_checklist,
                'total_checklist_done' => $total_checklist_done
            ),
            'request_stats' => $request_stats,
            'recent_requests' => $recent_requests,
            'recent_reviews' => $recent_reviews
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('customer_dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Customer Profile Management
     */
    public function profile() {
        $user_id = get_user_id();
        $user = get_user_data();

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('nama', 'Nama', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'nama' => $this->input->post('nama'),
                    'email' => $this->input->post('email'),
                    'telepon' => $this->input->post('telepon'),
                    'alamat' => $this->input->post('alamat')
                );

                $this->db->where('user_id', $user_id);
                if ($this->db->update('user', $data)) {
                    // Update session data
                    foreach ($data as $key => $value) {
                        $this->session->set_userdata($key, $value);
                    }
                    $this->session->set_flashdata('success', 'Profil berhasil diperbarui');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui profil');
                }
                redirect('customer_dashboard/profile');
                return;
            }
        }

        $data = array(
            'title' => 'Profil Customer - Eventique',
            'user' => get_user_data()
        );

        $this->load->view('templates/header', $data);
        $this->load->view('customer_dashboard/profile', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Customer Analytics
     */
    public function analytics() {
        $user_id = get_user_id();
        
        // Get event statistics
        $events = $this->Event_model->get_by_user($user_id);
        $event_stats = array(
            'total' => count($events),
            'draft' => 0,
            'aktif' => 0,
            'selesai' => 0
        );
        
        $total_budget = 0;
        foreach ($events as $event) {
            $event_stats[$event->status_event]++;
            $total_budget += $event->total_anggaran;
        }
        
        // Get vendor request statistics
        $request_stats = $this->Vendor_request_model->get_customer_stats($user_id);
        
        // Get monthly event trends (last 6 months)
        $monthly_events = array();
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $this->db->where('user_id', $user_id);
            $this->db->where('DATE_FORMAT(tanggal_event, "%Y-%m")', $month);
            $count = $this->db->count_all_results('event');
            $monthly_events[] = array(
                'month' => date('M Y', strtotime("-$i months")),
                'count' => $count
            );
        }

        $data = array(
            'title' => 'Analytics Customer - Eventique',
            'user' => get_user_data(),
            'event_stats' => $event_stats,
            'request_stats' => $request_stats,
            'total_budget' => $total_budget,
            'monthly_events' => $monthly_events
        );

        $this->load->view('templates/header', $data);
        $this->load->view('customer_dashboard/analytics', $data);
        $this->load->view('templates/footer');
    }
}