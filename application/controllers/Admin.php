<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        
        // Only admin can access this controller
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
            redirect('dashboard');
            return;
        }
        
        $this->load->model('Vendor_model');
        $this->load->model('User_model');
        $this->load->model('Event_model');
    }

    /**
     * Admin Dashboard
     */
    public function index() {
        // Get statistics using standardized status values
        $pending_vendors = $this->db->where('status_verifikasi', 'menunggu')->count_all_results('vendor');
        $total_vendors = $this->db->where('status_verifikasi', 'terverifikasi')->count_all_results('vendor');
        $rejected_vendors = $this->db->where('status_verifikasi', 'ditolak')->count_all_results('vendor');
        
        $this->db->where('peran', 'user');
        $total_customers = $this->db->count_all_results('users'); // Check 'users' table first
        if ($total_customers == 0) {
            $this->db->where('peran', 'user');
            $total_customers = $this->db->count_all_results('user');
        }
        
        $total_events = $this->db->count_all_results('event');

        // Get vendors with issues (no events for long time, etc.)
        $this->db->select('v.vendor_id, v.nama_usaha, COUNT(ev.event_id) as event_count');
        $this->db->from('vendor v');
        $this->db->join('event_vendor ev', 'v.vendor_id = ev.vendor_id', 'left');
        $this->db->where('v.status_verifikasi', 'terverifikasi');
        $this->db->group_by('v.vendor_id');
        $this->db->having('event_count', 0);
        $inactive_vendors = $this->db->get()->result();

        $data = array(
            'title' => 'Admin Dashboard - Eventique',
            'user' => get_user_data(),
            'pending_vendors' => $pending_vendors,
            'total_vendors' => $total_vendors,
            'rejected_vendors' => $rejected_vendors,
            'total_customers' => $total_customers,
            'total_events' => $total_events,
            'inactive_vendors' => $inactive_vendors
        );

        $this->load->view('templates/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Manage Vendors
     */
    public function vendors() {
        $status = $this->input->get('status') ?: 'all';
        
        $this->db->select('v.*, u.nama as nama_pemilik, u.email as email_pemilik');
        $this->db->from('vendor v');
        $this->db->join('users u', 'v.user_id = u.user_id', 'left');
        
        if ($status == 'pending') {
            $this->db->where('v.status_verifikasi', 'menunggu');
        } elseif ($status == 'verified') {
            $this->db->where('v.status_verifikasi', 'terverifikasi');
        } elseif ($status == 'rejected') {
            $this->db->where('v.status_verifikasi', 'ditolak');
        }
        
        $vendors = $this->db->get()->result();

        $data = array(
            'title' => 'Kelola Vendor - Admin',
            'user' => get_user_data(),
            'vendors' => $vendors,
            'status_filter' => $status
        );

        $this->load->view('templates/header', $data);
        $this->load->view('admin/vendors', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Manage Customers
     */
    public function customers() {
        $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
        $this->db->where('peran', 'user');
        $customers = $this->db->get('users')->result();
        
        if (empty($customers)) {
            $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
            $this->db->where('peran', 'user');
            $customers = $this->db->get('user')->result();
        }

        $data = array(
            'title' => 'Kelola Customer - Admin',
            'user' => get_user_data(),
            'customers' => $customers
        );

        $this->load->view('templates/header', $data);
        $this->load->view('admin/customers', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Approve Vendor
     */
    public function approve_vendor($vendor_id) {
        $vendor = $this->Vendor_model->get_by_id($vendor_id);
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Vendor tidak ditemukan');
            redirect('admin/vendors');
            return;
        }

        if ($this->Vendor_model->update($vendor_id, array('status_verifikasi' => 'terverifikasi'))) {
            // Update user role to vendor if linked
            if (!empty($vendor->user_id)) {
                // Update 'users' table (primary)
                $this->db->where('user_id', $vendor->user_id)->update('users', array('peran' => 'vendor'));
                // Update 'user' table (fallback/legacy)
                $this->db->where('user_id', $vendor->user_id)->update('user', array('peran' => 'vendor'));
            }
            $this->session->set_flashdata('success', 'Vendor berhasil diverifikasi');
        } else {
            $this->session->set_flashdata('error', 'Gagal memverifikasi vendor');
        }
        
        redirect('admin/vendors');
    }

    /**
     * Reject Vendor
     */
    public function reject_vendor($vendor_id) {
        if ($this->Vendor_model->update($vendor_id, array('status_verifikasi' => 'ditolak'))) {
            $this->session->set_flashdata('success', 'Vendor ditolak');
        } else {
            $this->session->set_flashdata('error', 'Gagal menolak vendor');
        }
        
        redirect('admin/vendors');
    }

    /**
     * View Vendor Details
     */
    public function vendor_detail($vendor_id) {
        $vendor = $this->Vendor_model->get_by_id($vendor_id);
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Vendor tidak ditemukan');
            redirect('admin/vendors');
            return;
        }

        // Get vendor's events
        $vendor_events = $this->Vendor_model->get_events($vendor_id);

        $data = array(
            'title' => 'Detail Vendor - Admin',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'vendor_events' => $vendor_events
        );

        $this->load->view('templates/header', $data);
        $this->load->view('admin/vendor_detail', $data);
        $this->load->view('templates/footer');
    }



    /**
     * Safely delete vendor and related data
     */
    private function safe_delete_vendor($vendor_id) {
        $vendor = $this->Vendor_model->get_by_id($vendor_id);
        if (!$vendor) {
            return array('success' => false, 'message' => 'Vendor tidak ditemukan');
        }

        // Check if vendor has active events
        $vendor_events = $this->Vendor_model->get_events($vendor_id);
        if (!empty($vendor_events)) {
            $active_events = array_filter($vendor_events, function($event) {
                return $event->status_event == 'aktif';
            });
            
            if (!empty($active_events)) {
                return array('success' => false, 'message' => 'Vendor memiliki event aktif');
            }
        }

        // Start transaction
        $this->db->trans_start();

        try {
            // Remove vendor from all events
            $this->db->where('vendor_id', $vendor_id);
            $this->db->delete('event_vendor');

            // NOTE: review_vendor table removed in non-payment revision
            // No need to delete vendor reviews as table no longer exists

            // Remove other related data if tables exist
            $related_tables = array('vendor_deliverable', 'favorite_vendor');
            foreach ($related_tables as $table) {
                if ($this->db->table_exists($table)) {
                    $this->db->where('vendor_id', $vendor_id);
                    $this->db->delete($table);
                }
            }

            // Delete the vendor
            $this->Vendor_model->delete($vendor_id);

            // If vendor had a linked user, revert their role to 'user'
            if (!empty($vendor->user_id)) {
                $this->db->where('user_id', $vendor->user_id);
                $this->db->update('users', array('peran' => 'user'));
                
                $this->db->where('user_id', $vendor->user_id);
                $this->db->update('user', array('peran' => 'user'));
            }

            // Complete transaction
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                return array('success' => false, 'message' => 'Gagal menghapus vendor');
            }

            return array('success' => true, 'message' => 'Vendor berhasil dihapus');

        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array('success' => false, 'message' => 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Delete Vendor (Admin only)
     */
    public function delete_vendor($vendor_id) {
        $result = $this->safe_delete_vendor($vendor_id);
        
        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }
        
        // Check if request came from detail page
        $referer = $this->input->server('HTTP_REFERER');
        if (strpos($referer, 'vendor_detail') !== false) {
            redirect('admin/vendors');
        } else {
            redirect('admin/vendors');
        }
    }

    /**
     * Bulk Delete Vendors (Admin only)
     */
    public function bulk_delete_vendors() {
        if ($this->input->method() != 'post') {
            redirect('admin/vendors');
            return;
        }

        $vendor_ids = $this->input->post('vendor_ids');
        if (empty($vendor_ids) || !is_array($vendor_ids)) {
            $this->session->set_flashdata('error', 'Tidak ada vendor yang dipilih');
            redirect('admin/vendors');
            return;
        }

        $deleted_count = 0;
        $failed_count = 0;
        $failed_vendors = array();

        foreach ($vendor_ids as $vendor_id) {
            $result = $this->safe_delete_vendor($vendor_id);
            
            if ($result['success']) {
                $deleted_count++;
            } else {
                $failed_count++;
                $vendor = $this->Vendor_model->get_by_id($vendor_id);
                if ($vendor) {
                    $failed_vendors[] = $vendor->nama_usaha . ' (' . $result['message'] . ')';
                }
            }
        }

        // Set appropriate flash message
        if ($deleted_count > 0 && $failed_count == 0) {
            $this->session->set_flashdata('success', "Berhasil menghapus {$deleted_count} vendor dari sistem");
        } elseif ($deleted_count > 0 && $failed_count > 0) {
            $message = "Berhasil menghapus {$deleted_count} vendor. {$failed_count} vendor gagal dihapus.";
            if (!empty($failed_vendors)) {
                $message .= " Detail: " . implode(', ', array_slice($failed_vendors, 0, 3));
                if (count($failed_vendors) > 3) {
                    $message .= " dan " . (count($failed_vendors) - 3) . " lainnya";
                }
            }
            $this->session->set_flashdata('warning', $message);
        } else {
            $message = "Gagal menghapus vendor.";
            if (!empty($failed_vendors)) {
                $message .= " Detail: " . implode(', ', array_slice($failed_vendors, 0, 3));
            }
            $this->session->set_flashdata('error', $message);
        }

        redirect('admin/vendors');
    }

    /**
     * View Customer Details
     */
    public function customer_detail($user_id) {
        $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
        $this->db->where('user_id', $user_id);
        $this->db->where('peran', 'user');
        $customer = $this->db->get('users')->row();
        
        if (!$customer) {
            $this->db->select('*, tanggal_terdaftar as tanggal_daftar');
            $this->db->where('user_id', $user_id);
            $this->db->where('peran', 'user');
            $customer = $this->db->get('user')->row();
        }
        
        if (!$customer) {
            $this->session->set_flashdata('error', 'Customer tidak ditemukan');
            redirect('admin/customers');
            return;
        }

        // Get customer's events
        $customer_events = $this->Event_model->get_by_user($user_id);

        $data = array(
            'title' => 'Detail Customer - Admin',
            'user' => get_user_data(),
            'customer' => $customer,
            'customer_events' => $customer_events
        );

        $this->load->view('templates/header', $data);
        $this->load->view('admin/customer_detail', $data);
        $this->load->view('templates/footer');
    }
}