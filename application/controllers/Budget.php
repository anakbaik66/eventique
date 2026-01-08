<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Budget extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Event_model');
        $this->load->model('Budget_model');
        $this->load->model('Vendor_model');
    }

    /**
     * Customer Budget Summary Dashboard
     */
    public function index() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Halaman ini hanya untuk customer');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $events = $this->Event_model->get_by_user($user_id);
        
        // Get budget summary for all events
        $budget_summaries = array();
        $total_all_budgets = 0;
        $total_all_spent = 0;
        
        foreach ($events as $event) {
            $summary = $this->Event_model->get_budget_summary($event->event_id);
            if ($summary) {
                $budget_summaries[$event->event_id] = $summary;
                $total_all_budgets += $summary['total_anggaran'];
                $total_all_spent += $summary['total_terpakai'];
            }
        }

        $data = array(
            'title' => 'Ringkasan Anggaran - Eventique',
            'user' => get_user_data(),
            'events' => $events,
            'budget_summaries' => $budget_summaries,
            'total_all_budgets' => $total_all_budgets,
            'total_all_spent' => $total_all_spent,
            'total_remaining' => $total_all_budgets - $total_all_spent
        );

        $this->load->view('templates/header', $data);
        $this->load->view('budget/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Detailed budget view for specific event
     */
    public function detail($event_id) {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Halaman ini hanya untuk customer');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $event = $this->Event_model->get_by_id($event_id);
        
        // Check if event belongs to user
        if (!$event || $event->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Event tidak ditemukan');
            redirect('budget');
            return;
        }

        $budget_summary = $this->Event_model->get_budget_summary($event_id);
        $budget_items = $this->Budget_model->get_by_event($event_id);
        $available_vendors = $this->Vendor_model->get_verified();
        
        // Load Vendor_request_model to get approved requests
        $this->load->model('Vendor_request_model');
        $approved_requests = $this->Vendor_request_model->get_approved_by_event($event_id);

        $data = array(
            'title' => 'Detail Anggaran - ' . $event->nama_event,
            'user' => get_user_data(),
            'event' => $event,
            'budget_summary' => $budget_summary,
            'budget_items' => $budget_items,
            'available_vendors' => $available_vendors,
            'approved_requests' => $approved_requests
        );

        $this->load->view('templates/header', $data);
        $this->load->view('budget/detail', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Add budget item
     */
    public function add_item() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('budget');
            return;
        }

        if ($this->input->method() == 'post') {
            $event_id = $this->input->post('event_id');
            $user_id = get_user_id();
            
            // Verify event ownership
            $event = $this->Event_model->get_by_id($event_id);
            if (!$event || $event->user_id != $user_id) {
                $this->session->set_flashdata('error', 'Event tidak ditemukan');
                redirect('budget');
                return;
            }

            $this->form_validation->set_rules('kategori_pengeluaran', 'Kategori', 'required');
            $this->form_validation->set_rules('detail_pengeluaran', 'Detail', 'required');
            $this->form_validation->set_rules('estimasi_biaya', 'Estimasi Biaya', 'required|numeric');

            if ($this->form_validation->run() == TRUE) {
                // Check if vendor_id column exists in budget table
                $columns = $this->db->list_fields('budget');
                $has_vendor_id = in_array('vendor_id', $columns);
                
                $data = array(
                    'event_id' => $event_id,
                    'kategori_pengeluaran' => $this->input->post('kategori_pengeluaran'),
                    'detail_pengeluaran' => $this->input->post('detail_pengeluaran'),
                    'estimasi_biaya' => $this->input->post('estimasi_biaya'),
                    'realisasi_biaya' => $this->input->post('realisasi_biaya') ?: 0
                );
                
                // Only add vendor_id if the column exists
                if ($has_vendor_id) {
                    $vendor_id = $this->input->post('vendor_id');
                    $data['vendor_id'] = !empty($vendor_id) ? $vendor_id : null;
                }

                if ($this->Budget_model->create($data)) {
                    $this->session->set_flashdata('success', 'Item budget berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan item budget');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        redirect('budget/detail/' . $this->input->post('event_id'));
    }

    /**
     * Update budget item
     */
    public function update_item($budget_id) {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('budget');
            return;
        }

        if ($this->input->method() == 'post') {
            $user_id = get_user_id();
            
            // Verify budget item ownership through event
            $budget_item = $this->Budget_model->get_by_id($budget_id);
            if (!$budget_item) {
                $this->session->set_flashdata('error', 'Item budget tidak ditemukan');
                redirect('budget');
                return;
            }

            $event = $this->Event_model->get_by_id($budget_item->event_id);
            if (!$event || $event->user_id != $user_id) {
                $this->session->set_flashdata('error', 'Akses ditolak');
                redirect('budget');
                return;
            }

            // Form validation
            $this->form_validation->set_rules('kategori_pengeluaran', 'Kategori', 'required');
            $this->form_validation->set_rules('detail_pengeluaran', 'Detail', 'required');
            $this->form_validation->set_rules('estimasi_biaya', 'Estimasi Biaya', 'required|numeric');

            if ($this->form_validation->run() == TRUE) {
                // Check if vendor_id column exists in budget table
                $columns = $this->db->list_fields('budget');
                $has_vendor_id = in_array('vendor_id', $columns);
                
                $data = array(
                    'kategori_pengeluaran' => $this->input->post('kategori_pengeluaran'),
                    'detail_pengeluaran' => $this->input->post('detail_pengeluaran'),
                    'estimasi_biaya' => $this->input->post('estimasi_biaya'),
                    'realisasi_biaya' => $this->input->post('realisasi_biaya') ?: 0
                );
                
                // Only add vendor_id if the column exists
                if ($has_vendor_id) {
                    $vendor_id = $this->input->post('vendor_id');
                    $data['vendor_id'] = !empty($vendor_id) ? $vendor_id : null;
                }

                if ($this->Budget_model->update($budget_id, $data)) {
                    $this->session->set_flashdata('success', 'Item budget berhasil diperbarui');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui item budget');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }

            redirect('budget/detail/' . $budget_item->event_id);
        }
    }

    /**
     * Delete budget item
     */
    public function delete_item($budget_id) {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('budget');
            return;
        }

        $user_id = get_user_id();
        
        // Verify budget item ownership through event
        $budget_item = $this->Budget_model->get_by_id($budget_id);
        if (!$budget_item) {
            $this->session->set_flashdata('error', 'Item budget tidak ditemukan');
            redirect('budget');
            return;
        }

        $event = $this->Event_model->get_by_id($budget_item->event_id);
        if (!$event || $event->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('budget');
            return;
        }

        if ($this->Budget_model->delete($budget_id)) {
            $this->session->set_flashdata('success', 'Item budget berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus item budget');
        }

        redirect('budget/detail/' . $budget_item->event_id);
    }

    /**
     * Get budget item data for editing (AJAX)
     */
    public function get_item($budget_id) {
        $role = get_user_data('peran');
        if ($role != 'user') {
            echo json_encode(['error' => 'Akses ditolak']);
            return;
        }

        $user_id = get_user_id();
        
        // Verify budget item ownership through event
        $budget_item = $this->Budget_model->get_by_id($budget_id);
        if (!$budget_item) {
            echo json_encode(['error' => 'Item budget tidak ditemukan']);
            return;
        }

        $event = $this->Event_model->get_by_id($budget_item->event_id);
        if (!$event || $event->user_id != $user_id) {
            echo json_encode(['error' => 'Akses ditolak']);
            return;
        }

        // Return budget item data as JSON
        echo json_encode([
            'success' => true,
            'data' => $budget_item
        ]);
    }

    /**
     * Auto-generate budget items from approved vendor requests
     */
    public function auto_generate_from_requests($event_id) {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('budget');
            return;
        }

        $user_id = get_user_id();
        $event = $this->Event_model->get_by_id($event_id);
        
        // Check if event belongs to user
        if (!$event || $event->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Event tidak ditemukan');
            redirect('budget');
            return;
        }

        // Load Vendor_request_model
        $this->load->model('Vendor_request_model');
        $approved_requests = $this->Vendor_request_model->get_approved_by_event($event_id);
        
        if (empty($approved_requests)) {
            $this->session->set_flashdata('info', 'Tidak ada vendor request yang disetujui untuk event ini');
            redirect('budget/detail/' . $event_id);
            return;
        }
        
        $generated_count = 0;
        $skipped_count = 0;
        
        foreach ($approved_requests as $request) {
            // Check if budget item already exists for this request
            $existing = $this->Budget_model->get_by_vendor_request($event_id, $request->vendor_id, $request->layanan_diminta);
            
            if (!$existing) {
                // Determine category based on service type
                $kategori = $this->determine_category($request->layanan_diminta, $request->kategori_layanan);
                
                $data = array(
                    'event_id' => $event_id,
                    'vendor_id' => $request->vendor_id,
                    'kategori_pengeluaran' => $kategori,
                    'detail_pengeluaran' => $request->layanan_diminta . ' - ' . $request->vendor_name,
                    'estimasi_biaya' => $request->budget_estimasi,
                    'realisasi_biaya' => 0
                );
                
                if ($this->Budget_model->create($data)) {
                    $generated_count++;
                }
            } else {
                $skipped_count++;
            }
        }
        
        if ($generated_count > 0) {
            $message = "Berhasil menambahkan {$generated_count} item budget dari vendor yang disetujui";
            if ($skipped_count > 0) {
                $message .= " ({$skipped_count} item sudah ada sebelumnya)";
            }
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('info', 'Semua item budget dari vendor yang disetujui sudah ada');
        }
        
        redirect('budget/detail/' . $event_id);
    }

    /**
     * Determine budget category based on service type
     */
    private function determine_category($layanan, $kategori_vendor) {
        // Map service types to budget categories
        $service_mapping = array(
            'dekorasi' => 'Dekorasi',
            'catering' => 'Catering', 
            'fotografi' => 'Dokumentasi',
            'dokumentasi' => 'Dokumentasi',
            'sound' => 'Sound System',
            'musik' => 'Entertainment',
            'entertainment' => 'Entertainment',
            'venue' => 'Venue',
            'transport' => 'Transport',
            'akomodasi' => 'Akomodasi'
        );
        
        $layanan_lower = strtolower($layanan);
        $kategori_lower = strtolower($kategori_vendor);
        
        // Check service name first
        foreach ($service_mapping as $keyword => $category) {
            if (strpos($layanan_lower, $keyword) !== false) {
                return $category;
            }
        }
        
        // Check vendor category
        foreach ($service_mapping as $keyword => $category) {
            if (strpos($kategori_lower, $keyword) !== false) {
                return $category;
            }
        }
        
        // Default to vendor category or "Lainnya"
        return $kategori_vendor ?: 'Lainnya';
    }

    /**
     * Export budget to PDF/Excel (future enhancement)
     */
    public function export($event_id, $format = 'pdf') {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('budget');
            return;
        }

        // TODO: Implement PDF/Excel export
        $this->session->set_flashdata('info', 'Fitur export akan tersedia segera');
        redirect('budget/detail/' . $event_id);
    }
}