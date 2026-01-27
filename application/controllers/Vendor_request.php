<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Request Controller
 * DEPRECATED - Non-Payment Revision (27 Januari 2026)
 * 
 * Vendor request/booking system removed in non-payment platform revision.
 * This file is kept for backward compatibility but all functionality is disabled.
 * 
 * Eventique is now a planning-only platform. Vendor-user communication happens
 * outside the system. User can only plan/reference vendors in their events.
 * 
 * All methods in this controller now redirect to dashboard.
 */
class Vendor_request extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        // Models removed - not needed for deprecated functionality
    }

    /**
     * Placeholder for all vendor request methods
     * Redirect with informative message
     */
    private function redirect_deprecated() {
        $this->session->set_flashdata('info', 'Fitur permintaan vendor telah dihapus. Gunakan fitur perencanaan event untuk menambahkan vendor yang ingin Anda gunakan. Komunikasi dengan vendor dilakukan di luar sistem.');
        redirect('dashboard');
    }

    /**
     * Customer - Request vendor service (DEPRECATED)
     */
    public function create() {
        $this->redirect_deprecated();
    }

    /**
     * Customer - View my requests (DEPRECATED)
     */
    public function my_requests() {
        $this->redirect_deprecated();
    }

    /**
     * Vendor - View incoming requests (DEPRECATED)
     */
    public function vendor_requests() {
        $this->redirect_deprecated();
    }

    /**
     * Vendor - View incoming requests simple version (DEPRECATED)
     */
    public function vendor_requests_test() {
        $this->redirect_deprecated();
    }

    /**
     * Admin - View all requests (DEPRECATED)
     */
    public function admin_requests() {
        $this->redirect_deprecated();
    }

    /**
     * Approve vendor request (DEPRECATED)
     */
    public function approve() {
        $this->redirect_deprecated();
    }

    /**
     * Reject vendor request (DEPRECATED)
     */
    public function reject() {
        $this->redirect_deprecated();
    }

    /**
     * Mark request as completed (DEPRECATED)
     */
    public function mark_complete() {
        $this->redirect_deprecated();
    }

    /**
     * Get request details (AJAX - DEPRECATED)
     */
    public function detail() {
        $this->redirect_deprecated();
    }

    /**
     * Delete request (DEPRECATED)
     */
    public function delete() {
        $this->redirect_deprecated();
    }

    /**
     * Admin delete request (DEPRECATED)
     */
    public function admin_delete() {
        $this->redirect_deprecated();
    }

    /**
     * Update request (DEPRECATED)
     */
    public function update() {
        $this->redirect_deprecated();
    }

    /**
     * Get requests (AJAX - DEPRECATED)
     */
    public function get_requests() {
        $this->redirect_deprecated();
    }

    /**
     * Get request form (DEPRECATED)
     */
    public function get_request_form() {
        $this->redirect_deprecated();
    }
}