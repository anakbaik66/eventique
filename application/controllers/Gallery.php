<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        $this->load->model('Gallery_model');
        $this->load->model('Tema_model');
    }

    /**
     * Gallery index - Browse inspirations
     */
    public function index() {
        $kategori = $this->input->get('kategori');
        $search = $this->input->get('search');
        
        // Get gallery items with filters
        $galleries = $this->Gallery_model->get_approved($kategori, $search);
        
        // Get categories for filter
        $categories = $this->Gallery_model->get_categories();
        
        $data = array(
            'title' => 'Gallery Inspirasi - Eventique',
            'user' => get_user_data(),
            'galleries' => $galleries,
            'categories' => $categories,
            'selected_kategori' => $kategori,
            'search_query' => $search
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('gallery/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * My favorites - Saved inspirations
     */
    public function favorites() {
        $user_id = get_user_id();
        $favorites = $this->Gallery_model->get_user_favorites($user_id);
        
        $data = array(
            'title' => 'Inspirasi Favorit - Eventique',
            'user' => get_user_data(),
            'favorites' => $favorites
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('gallery/favorites', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Add to favorites
     */
    public function add_favorite($gallery_id) {
        $user_id = get_user_id();
        
        // Check if already favorited
        if ($this->Gallery_model->is_favorited($user_id, $gallery_id)) {
            $this->session->set_flashdata('info', 'Inspirasi sudah ada di favorit Anda');
        } else {
            if ($this->Gallery_model->add_favorite($user_id, $gallery_id)) {
                $this->session->set_flashdata('success', 'Inspirasi ditambahkan ke favorit');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan ke favorit');
            }
        }
        
        redirect('gallery');
    }

    /**
     * Remove from favorites
     */
    public function remove_favorite($gallery_id) {
        $user_id = get_user_id();
        
        if ($this->Gallery_model->remove_favorite($user_id, $gallery_id)) {
            $this->session->set_flashdata('success', 'Inspirasi dihapus dari favorit');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus dari favorit');
        }
        
        redirect('gallery/favorites');
    }

    /**
     * Upload new inspiration (for vendors/admin)
     */
    public function upload() {
        $role = get_user_data('peran');
        if (!in_array($role, array('vendor', 'admin'))) {
            $this->session->set_flashdata('error', 'Hanya vendor dan admin yang dapat mengunggah inspirasi');
            redirect('gallery');
            return;
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('judul', 'Judul', 'required');
            $this->form_validation->set_rules('kategori', 'Kategori', 'required');

            if ($this->form_validation->run() == TRUE) {
                // Handle file upload
                if (!empty($_FILES['gambar']['name'])) {
                    $config['upload_path'] = FCPATH . 'uploads/gallery/';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';
                    $config['max_size'] = 5120; // 5MB
                    $config['file_name'] = time() . '_' . $_FILES['gambar']['name'];
                    
                    // Create directory if not exists
                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0755, true);
                    }
                    
                    $this->load->library('upload', $config);
                    
                    if ($this->upload->do_upload('gambar')) {
                        $upload_data = $this->upload->data();
                        
                        $data = array(
                            'user_id' => get_user_id(),
                            'judul' => $this->input->post('judul'),
                            'kategori' => $this->input->post('kategori'),
                            'deskripsi' => $this->input->post('deskripsi'),
                            'gambar_url' => 'uploads/gallery/' . $upload_data['file_name'],
                            'status_verifikasi' => ($role == 'admin') ? 'disetujui' : 'menunggu'
                        );
                        
                        if ($this->Gallery_model->create($data)) {
                            $message = ($role == 'admin') ? 'Inspirasi berhasil diunggah' : 'Inspirasi berhasil diunggah dan menunggu verifikasi admin';
                            $this->session->set_flashdata('success', $message);
                        } else {
                            $this->session->set_flashdata('error', 'Gagal menyimpan data');
                        }
                    } else {
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                    }
                } else {
                    $this->session->set_flashdata('error', 'Pilih gambar untuk diunggah');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
            
            redirect('gallery/upload');
            return;
        }

        $data = array(
            'title' => 'Upload Inspirasi - Eventique',
            'user' => get_user_data()
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('gallery/upload', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Admin - Manage gallery submissions
     */
    public function manage() {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('gallery');
            return;
        }

        $status = $this->input->get('status') ?: 'menunggu';
        $galleries = $this->Gallery_model->get_by_status($status);

        $data = array(
            'title' => 'Kelola Gallery - Admin',
            'user' => get_user_data(),
            'galleries' => $galleries,
            'status_filter' => $status
        );
        
        $this->load->view('templates/header', $data);
        $this->load->view('gallery/manage', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Admin - Approve gallery item
     */
    public function approve($gallery_id) {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('gallery');
            return;
        }

        if ($this->Gallery_model->update_status($gallery_id, 'disetujui')) {
            $this->session->set_flashdata('success', 'Inspirasi disetujui');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui inspirasi');
        }
        
        redirect('gallery/manage');
    }

    /**
     * Admin - Reject gallery item
     */
    public function reject($gallery_id) {
        $role = get_user_data('peran');
        if ($role != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('gallery');
            return;
        }

        if ($this->Gallery_model->update_status($gallery_id, 'ditolak')) {
            $this->session->set_flashdata('success', 'Inspirasi ditolak');
        } else {
            $this->session->set_flashdata('error', 'Gagal menolak inspirasi');
        }
        
        redirect('gallery/manage');
    }

    /**
     * Get gallery detail (AJAX)
     */
    public function detail($gallery_id) {
        $gallery = $this->Gallery_model->get_by_id($gallery_id);
        if (!$gallery) {
            echo '<p class="text-center text-muted">Inspirasi tidak ditemukan</p>';
            return;
        }

        $user_id = get_user_id();
        $is_favorited = $this->Gallery_model->is_favorited($user_id, $gallery_id);

        echo '<div class="text-center">';
        echo '<img src="' . base_url($gallery->gambar_url) . '" class="img-fluid rounded mb-3" style="max-height: 400px;">';
        echo '<h5>' . htmlspecialchars($gallery->judul) . '</h5>';
        
        if (!empty($gallery->kategori)) {
            echo '<span class="badge badge-gradient mb-2">' . htmlspecialchars($gallery->kategori) . '</span><br>';
        }
        
        if (!empty($gallery->deskripsi)) {
            echo '<p class="text-muted">' . htmlspecialchars($gallery->deskripsi) . '</p>';
        }
        
        echo '<small class="text-muted">Oleh: ' . htmlspecialchars($gallery->uploader_name ?: 'Admin') . '</small>';
        
        if (get_user_data('peran') == 'user') {
            if ($is_favorited) {
                echo '<br><button class="btn btn-danger btn-sm mt-2" onclick="removeFromFavoriteModal(' . $gallery_id . ')">
                        <i class="bi bi-heart-fill me-1"></i>Hapus dari Favorit
                      </button>';
            } else {
                echo '<br><button class="btn btn-outline-primary btn-sm mt-2" onclick="addToFavoriteModal(' . $gallery_id . ')">
                        <i class="bi bi-heart me-1"></i>Tambah ke Favorit
                      </button>';
            }
        }
        
        echo '</div>';
        
        echo '<script>
        function addToFavoriteModal(galleryId) {
            fetch(BASE_URL + "gallery/add_favorite/" + galleryId, { method: "POST" })
            .then(() => location.reload());
        }
        function removeFromFavoriteModal(galleryId) {
            fetch(BASE_URL + "gallery/remove_favorite/" + galleryId, { method: "POST" })
            .then(() => location.reload());
        }
        </script>';
    }
}