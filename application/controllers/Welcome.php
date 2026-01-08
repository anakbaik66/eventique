<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function index() {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        
        // Load landing page
        $this->load->model('Tema_model');
        $this->load->model('Vendor_model');
        
        $data = array(
            'title' => 'Eventique - Platform Perencanaan Event Terbaik',
            'temas' => $this->Tema_model->get_all(),
            'vendors' => $this->Vendor_model->get_verified()
        );
        
        $this->load->view('welcome/index', $data);
    }
}
