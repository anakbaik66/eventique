<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Event_model');
        $this->load->model('Checklist_model');
    }

    /**
     * Dashboard index - Route to role-specific dashboards
     */
    public function index() {
        $role = get_user_data('peran');
        $user_id = get_user_id();
        
        // Redirect based on role
        if ($role == 'admin') {
            redirect('admin');
            return;
        } elseif ($role == 'vendor') {
            // Check if vendor has profile
            $this->load->model('Vendor_model');
            $vendor = $this->Vendor_model->get_by_user($user_id);
            if ($vendor) {
                redirect('vendor_dashboard');
            } else {
                // Vendor doesn't have profile, redirect to apply
                redirect('vendor/apply');
            }
            return;
        } else {
            // Customer dashboard
            redirect('customer_dashboard');
            return;
        }
    }

    /**
     * Customer Dashboard (moved from main dashboard)
     */
    public function customer() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Halaman ini hanya untuk customer');
            redirect('dashboard');
            return;
        }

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
        
        $data = array(
            'title' => 'Dashboard Customer - Eventique',
            'user' => get_user_data(),
            'events' => $events,
            'stats' => array(
                'total_events' => $total_events,
                'upcoming_events' => $upcoming_events,
                'total_checklist' => $total_checklist,
                'total_checklist_done' => $total_checklist_done
            )
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/customer', $data);
        $this->load->view('templates/footer');
    }
}
