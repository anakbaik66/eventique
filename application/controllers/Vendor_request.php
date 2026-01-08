<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_request extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Vendor_request_model');
        $this->load->model('Vendor_model');
        $this->load->model('Event_model');
        $this->load->model('Review_model');
    }

    /**
     * Customer - Request vendor service
     */
    public function create() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Hanya customer yang dapat membuat request vendor');
            redirect('dashboard');
            return;
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('vendor_id', 'Vendor', 'required');
            $this->form_validation->set_rules('layanan_diminta', 'Layanan', 'required');
            $this->form_validation->set_rules('deskripsi_kebutuhan', 'Deskripsi Kebutuhan', 'required');
            $this->form_validation->set_rules('budget_estimasi', 'Budget Estimasi', 'required|numeric');
            $this->form_validation->set_rules('tanggal_acara', 'Tanggal Acara', 'required');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'user_id' => get_user_id(),
                    'vendor_id' => $this->input->post('vendor_id'),
                    'event_id' => $this->input->post('event_id') ?: null,
                    'layanan_diminta' => $this->input->post('layanan_diminta'),
                    'deskripsi_kebutuhan' => $this->input->post('deskripsi_kebutuhan'),
                    'budget_estimasi' => $this->input->post('budget_estimasi'),
                    'tanggal_acara' => $this->input->post('tanggal_acara'),
                    'status_request' => 'menunggu'
                );

                if ($this->Vendor_request_model->create($data)) {
                    $this->session->set_flashdata('success', 'Request berhasil dikirim ke vendor. Tunggu konfirmasi dari vendor.');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengirim request');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        redirect('vendor');
    }

    /**
     * Customer - View my requests
     */
    public function my_requests() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $requests = $this->Vendor_request_model->get_by_user($user_id);

        // Add review status to each request
        foreach ($requests as $request) {
            $request->already_reviewed = false;
            if ($request->status_request == 'selesai') {
                $request->already_reviewed = $this->Review_model->has_reviewed($user_id, $request->vendor_id, $request->request_id);
            }
        }

        $data = array(
            'title' => 'Request Saya - Eventique',
            'user' => get_user_data(),
            'requests' => $requests
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_request/my_requests', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor - View incoming requests (Simple version for debugging)
     */
    public function vendor_requests_test() {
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

        $requests = $this->Vendor_request_model->get_by_vendor($vendor->vendor_id);

        $data = array(
            'title' => 'Request Masuk - Test - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'requests' => $requests
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_request/vendor_requests_simple', $data);
        $this->load->view('templates/footer');
    }
    public function vendor_requests() {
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

        $requests = $this->Vendor_request_model->get_by_vendor($vendor->vendor_id);

        $data = array(
            'title' => 'Request Masuk - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'requests' => $requests
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_request/vendor_requests', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor - Approve request
     */
    public function approve($request_id) {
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

        // Verify request belongs to this vendor
        $request = $this->Vendor_request_model->get_by_id($request_id);
        if (!$request || $request->vendor_id != $vendor->vendor_id) {
            $this->session->set_flashdata('error', 'Request tidak ditemukan');
            redirect('vendor_request/vendor_requests');
            return;
        }

        $catatan = $this->input->post('catatan_vendor') ?: 'Request disetujui';
        
        if ($this->Vendor_request_model->update_status($request_id, 'disetujui', $catatan)) {
            $this->session->set_flashdata('success', 'Request disetujui. Customer dapat menghubungi Anda via WhatsApp.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui request');
        }

        redirect('vendor_request/vendor_requests');
    }

    /**
     * Vendor - Reject request
     */
    public function reject($request_id) {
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

        // Verify request belongs to this vendor
        $request = $this->Vendor_request_model->get_by_id($request_id);
        if (!$request || $request->vendor_id != $vendor->vendor_id) {
            $this->session->set_flashdata('error', 'Request tidak ditemukan');
            redirect('vendor_request/vendor_requests');
            return;
        }

        $catatan = $this->input->post('catatan_vendor') ?: 'Request ditolak';
        
        if ($this->Vendor_request_model->update_status($request_id, 'ditolak', $catatan)) {
            $this->session->set_flashdata('success', 'Request ditolak');
        } else {
            $this->session->set_flashdata('error', 'Gagal menolak request');
        }

        redirect('vendor_request/vendor_requests');
    }

    /**
     * Mark request as completed (for review system)
     */
    public function complete($request_id) {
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

        // Verify request belongs to this vendor
        $request = $this->Vendor_request_model->get_by_id($request_id);
        if (!$request || $request->vendor_id != $vendor->vendor_id) {
            $this->session->set_flashdata('error', 'Request tidak ditemukan');
            redirect('vendor_request/vendor_requests');
            return;
        }

        if ($this->Vendor_request_model->update_status($request_id, 'selesai', 'Layanan telah selesai')) {
            $this->session->set_flashdata('success', 'Request ditandai selesai. Customer dapat memberikan review.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menandai request selesai');
        }

        redirect('vendor_request/vendor_requests');
    }

    /**
     * Admin - Manage all vendor requests
     */
    public function manage_requests() {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
            redirect('dashboard');
            return;
        }

        // Get all requests with details
        $this->db->select('vr.*, u.nama as customer_name, u.email as customer_email, v.nama_usaha as vendor_name, e.nama_event');
        $this->db->from('vendor_requests vr');
        $this->db->join('user u', 'vr.user_id = u.user_id');
        $this->db->join('vendor v', 'vr.vendor_id = v.vendor_id');
        $this->db->join('event e', 'vr.event_id = e.event_id', 'left');
        $this->db->order_by('vr.tanggal_request', 'DESC');
        $requests = $this->db->get()->result();

        // Get statistics
        $stats = array(
            'total' => count($requests),
            'menunggu' => count(array_filter($requests, function($r) { return $r->status_request == 'menunggu'; })),
            'disetujui' => count(array_filter($requests, function($r) { return $r->status_request == 'disetujui'; })),
            'ditolak' => count(array_filter($requests, function($r) { return $r->status_request == 'ditolak'; })),
            'selesai' => count(array_filter($requests, function($r) { return $r->status_request == 'selesai'; }))
        );

        $data = array(
            'title' => 'Kelola Request Vendor - Admin',
            'user' => get_user_data(),
            'requests' => $requests,
            'stats' => $stats
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor_request/admin_requests', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Admin - Delete request
     */
    public function admin_delete($request_id) {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        if ($this->Vendor_request_model->delete($request_id)) {
            $this->session->set_flashdata('success', 'Request berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus request');
        }

        redirect('vendor_request/manage_requests');
    }
    public function detail($request_id) {
        $request = $this->Vendor_request_model->get_detail($request_id);
        if (!$request) {
            echo '<p class="text-center text-muted">Request tidak ditemukan</p>';
            return;
        }

        $role = get_user_data('peran');
        $user_id = get_user_id();

        // Check access permission
        if ($role == 'vendor') {
            $vendor = $this->Vendor_model->get_by_user($user_id);
            if (!$vendor || $request->vendor_id != $vendor->vendor_id) {
                echo '<p class="text-center text-muted">Akses ditolak</p>';
                return;
            }
        } elseif ($role == 'user') {
            if ($request->user_id != $user_id) {
                echo '<p class="text-center text-muted">Akses ditolak</p>';
                return;
            }
        }

        echo '<div class="request-detail">';
        echo '<h6>Detail Request</h6>';
        echo '<div class="row">';
        echo '<div class="col-md-6">';
        echo '<p><strong>Customer:</strong> ' . htmlspecialchars($request->customer_name) . '</p>';
        echo '<p><strong>Vendor:</strong> ' . htmlspecialchars($request->vendor_name) . '</p>';
        echo '<p><strong>Layanan:</strong> ' . htmlspecialchars($request->layanan_diminta) . '</p>';
        echo '<p><strong>Budget:</strong> Rp ' . number_format($request->budget_estimasi, 0, ',', '.') . '</p>';
        echo '</div>';
        echo '<div class="col-md-6">';
        echo '<p><strong>Tanggal Acara:</strong> ' . date('d M Y', strtotime($request->tanggal_acara)) . '</p>';
        echo '<p><strong>Status:</strong> <span class="badge badge-' . $request->status_request . '">' . ucfirst($request->status_request) . '</span></p>';
        echo '<p><strong>Tanggal Request:</strong> ' . date('d M Y H:i', strtotime($request->tanggal_request)) . '</p>';
        echo '</div>';
        echo '</div>';
        echo '<div class="mt-3">';
        echo '<p><strong>Deskripsi Kebutuhan:</strong></p>';
        echo '<p>' . nl2br(htmlspecialchars($request->deskripsi_kebutuhan)) . '</p>';
        echo '</div>';
        
        if (!empty($request->catatan_vendor)) {
            echo '<div class="mt-3">';
            echo '<p><strong>Catatan Vendor:</strong></p>';
            echo '<p>' . nl2br(htmlspecialchars($request->catatan_vendor)) . '</p>';
            echo '</div>';
        }

        // WhatsApp button for approved requests
        if ($request->status_request == 'disetujui' && !empty($request->vendor_whatsapp)) {
            $whatsapp_message = urlencode("Halo, saya tertarik dengan layanan {$request->layanan_diminta} untuk acara pada " . date('d M Y', strtotime($request->tanggal_acara)) . ". Budget estimasi: Rp " . number_format($request->budget_estimasi, 0, ',', '.'));
            $whatsapp_url = "https://wa.me/{$request->vendor_whatsapp}?text={$whatsapp_message}";
            
            echo '<div class="mt-3 text-center">';
            echo '<a href="' . $whatsapp_url . '" target="_blank" class="btn btn-success">';
            echo '<i class="bi bi-whatsapp me-1"></i>Hubungi via WhatsApp';
            echo '</a>';
            echo '</div>';
        }

        echo '</div>';
    }
}