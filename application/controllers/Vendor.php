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

        $data = array(
            'title' => 'Cari Vendor - Eventique',
            'user' => get_user_data(),
            'vendors' => $vendors_for_select,
            'vendor_list' => $vendor_list,
            'events' => $this->Event_model->get_by_user($user_id),
            'selected_kategori' => $kategori
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('vendor/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * View events assigned to the current vendor
     */
    public function my_events() {
        $role = get_user_data('peran');
        if ($role != 'vendor' && $role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $vendor = $this->Vendor_model->get_by_user($user_id);
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Profil vendor tidak ditemukan. Silakan lengkapi profil vendor Anda terlebih dahulu.');
            redirect('vendor/apply');
            return;
        }

        $events = $this->Vendor_model->get_events($vendor->vendor_id);

        $data = array(
            'title' => 'Tugas Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'events' => $events
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor/my_events', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Upload deliverable for an event (vendor only)
     */
    public function upload_deliverable($event_id = null) {
        $role = get_user_data('peran');
        if ($role != 'vendor' && $role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('vendor/orders');
            return;
        }

        $user_id = get_user_id();
        $vendor = $this->Vendor_model->get_by_user($user_id);
        if (!$vendor) {
            $this->session->set_flashdata('error', 'Profil vendor tidak ditemukan');
            redirect('vendor/apply');
            return;
        }

        // Check if event exists and vendor is assigned to it
        $this->load->model('Event_vendor_model');
        $assignment = $this->Event_vendor_model->get_vendor_event($vendor->vendor_id, $event_id);
        if (!$assignment) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke event ini');
            redirect('vendor/orders');
            return;
        }

        if ($this->input->method() == 'post') {
            if (empty($_FILES['deliverable']['name']) || !$event_id) {
                $this->session->set_flashdata('error', 'File atau event tidak disediakan');
                redirect('vendor/orders');
                return;
            }

            // Create upload directory
            $uploadDir = FCPATH . 'uploads/vendor/' . $vendor->vendor_id . '/';
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    $this->session->set_flashdata('error', 'Gagal membuat direktori upload');
                    redirect('vendor/orders');
                    return;
                }
            }

            $orig = $_FILES['deliverable']['name'];
            $safe = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
            $target = $uploadDir . $safe;

            // Validate file type (optional)
            $allowed_types = array('jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'zip');
            $file_ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            
            if (!in_array($file_ext, $allowed_types)) {
                $this->session->set_flashdata('error', 'Tipe file tidak diizinkan. Gunakan: ' . implode(', ', $allowed_types));
                redirect('vendor/upload_deliverable/' . $event_id);
                return;
            }

            if (move_uploaded_file($_FILES['deliverable']['tmp_name'], $target)) {
                // Since vendor_deliverable table doesn't exist, we'll store info in a simple way
                // You can create the table later or use file system only
                $this->session->set_flashdata('success', 'File berhasil diunggah ke: uploads/vendor/' . $vendor->vendor_id . '/' . $safe);
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah file');
            }

            redirect('vendor/orders');
            return;
        }

        // Get event details
        $this->load->model('Event_model');
        $event = $this->Event_model->get_by_id($event_id);

        $data = array(
            'title' => 'Unggah Deliverable - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'event' => $event,
            'event_id' => $event_id
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor/upload_deliverable', $data);
        $this->load->view('templates/footer');
    }

    /**
     * List deliverables for current vendor
     */
    public function deliverables() {
        $role = get_user_data('peran');
        if ($role != 'vendor' && $role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('vendor/orders');
            return;
        }
        
        $user_id = get_user_id();
        $vendor = $this->Vendor_model->get_by_user($user_id);
        if (!$vendor) { 
            $this->session->set_flashdata('error', 'Profil vendor tidak ditemukan'); 
            redirect('vendor/apply'); 
            return; 
        }

        // Since vendor_deliverable table doesn't exist, we'll scan the file system
        $uploadDir = FCPATH . 'uploads/vendor/' . $vendor->vendor_id . '/';
        $items = array();
        
        if (is_dir($uploadDir)) {
            $files = scandir($uploadDir);
            foreach ($files as $file) {
                if ($file != '.' && $file != '..' && is_file($uploadDir . $file)) {
                    $items[] = (object) array(
                        'filename' => 'uploads/vendor/' . $vendor->vendor_id . '/' . $file,
                        'original_name' => $file,
                        'upload_date' => date('Y-m-d H:i:s', filemtime($uploadDir . $file)),
                        'file_size' => filesize($uploadDir . $file)
                    );
                }
            }
        }

        $data = array(
            'title' => 'Deliverable Saya - Eventique', 
            'user' => get_user_data(), 
            'vendor' => $vendor, 
            'items' => $items
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('vendor/deliverables', $data);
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
                // User is already verified vendor, redirect to their events
                redirect('vendor/my_events');
                return;
            }
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('nama_usaha', 'Nama Usaha', 'required');
            $this->form_validation->set_rules('kategori_layanan', 'Kategori Layanan', 'required');
            $this->form_validation->set_rules('kontak', 'Kontak', 'required');

            if ($this->form_validation->run() == TRUE) {
                // Delete existing application if any
                if ($existing) {
                    $this->db->where('user_id', $user_id)->delete('vendor');
                }

                $data = array(
                    'user_id' => $user_id,
                    'nama_usaha' => $this->input->post('nama_usaha'),
                    'kategori_layanan' => $this->input->post('kategori_layanan'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'harga_minimal' => $this->input->post('harga_minimal') ?: 0,
                    'alamat' => $this->input->post('alamat'),
                    'kontak' => $this->input->post('kontak'),
                    'status_verifikasi' => 'menunggu'
                );

                if ($this->Vendor_model->create($data)) {
                    $this->session->set_flashdata('success', 'Permohonan vendor berhasil dikirim! Tunggu verifikasi dari admin. Anda akan mendapat notifikasi melalui email.');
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
            // If vendor has a linked user, promote them to role 'vendor'
            if (!empty($vendor->user_id)) {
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
                    'kategori_layanan' => $this->input->post('kategori_layanan'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'harga_minimal' => $this->input->post('harga_minimal') ?: 0,
                    'alamat' => $this->input->post('alamat'),
                    'kontak' => $this->input->post('kontak'),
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
     * Add vendor to event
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
                $this->session->set_flashdata('error', 'event_id dan vendor_id wajib diisi');
                redirect('vendor');
                return;
            }

            // Check if already added
            if ($this->Event_vendor_model->vendor_exists_in_event($event_id, $vendor_id)) {
                $this->session->set_flashdata('error', 'Vendor sudah ada di event ini');
                redirect('vendor');
                return;
            }

            $data = array(
                'event_id' => $event_id,
                'vendor_id' => $vendor_id,
                'peran_vendor' => $peran_vendor
            );

            if ($this->Event_vendor_model->add_vendor($data)) {
                $this->session->set_flashdata('success', 'Vendor berhasil ditambahkan ke event! Checklist otomatis telah dibuat.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan vendor ke event');
            }
        }
        
        redirect('vendor');
    }

    /**
     * Remove vendor from event
     */
    public function remove_from_event($event_vendor_id) {
        $role = get_user_data('peran');
        if (!in_array($role, array('user', 'admin'))) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk melepas vendor dari event');
            redirect('vendor');
            return;
        }

        if ($this->Event_vendor_model->remove($event_vendor_id)) {
            $this->session->set_flashdata('success', 'Vendor berhasil dilepas dari event');
        } else {
            $this->session->set_flashdata('error', 'Gagal melepas vendor dari event');
        }
        
        redirect('vendor');
    }

    /**
     * Vendor profile management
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

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'nama_usaha' => $this->input->post('nama_usaha'),
                    'kategori_layanan' => $this->input->post('kategori_layanan'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'harga_minimal' => $this->input->post('harga_minimal') ?: 0,
                    'alamat' => $this->input->post('alamat'),
                    'kontak' => $this->input->post('kontak')
                );

                if ($this->Vendor_model->update($vendor->vendor_id, $data)) {
                    $this->session->set_flashdata('success', 'Profil vendor berhasil diperbarui');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui profil');
                }
                redirect('vendor/profile');
                return;
            }
        }

        $data = array(
            'title' => 'Profil Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor/profile', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor orders/bookings
     */
    public function orders() {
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

        // Get events where this vendor is assigned
        $orders = $this->Vendor_model->get_events($vendor->vendor_id);

        $data = array(
            'title' => 'Pesanan Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'orders' => $orders
        );

        $this->load->view('templates/header', $data);
        $this->load->view('vendor/orders', $data);
        $this->load->view('templates/footer');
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
