<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Review Controller
 * DEPRECATED - Non-Payment Revision (27 Januari 2026)
 * 
 * Review system removed in non-payment platform revision.
 * Vendor work is not tracked or managed by system anymore.
 * Eventique is a planning tool, not a service delivery platform.
 * 
 * All methods in this controller now redirect to dashboard.
 */
class Review extends CI_Controller {

    public function __construct() {
        parent::__construct();
        require_login();
        // Models removed - not needed for deprecated functionality
    }

    /**
     * Placeholder for all review methods
     * Redirect with informative message
     */
    private function redirect_deprecated() {
        $this->session->set_flashdata('info', 'Sistem review vendor telah dihapus. Eventique adalah platform perencanaan event, bukan platform pengelolaan jasa vendor.');
        redirect('dashboard');
    }

    /**
     * Customer - Create review for vendor (DEPRECATED)
     */
    public function create() {
        $this->redirect_deprecated();
    }

    /**
     * Customer - View my reviews (DEPRECATED)
     */
    public function my_reviews() {
        $this->redirect_deprecated();
    }

    /**
     * Vendor - View reviews (DEPRECATED)
     */
    public function vendor_reviews() {
        $this->redirect_deprecated();
    }

    /**
     * Admin - Manage reviews (DEPRECATED)
     */
    public function admin_reviews() {
        $this->redirect_deprecated();
    }

    /**
     * Get review form (AJAX - DEPRECATED)
     */
    public function form() {
        $this->redirect_deprecated();
    }

    /**
     * Get review details (AJAX - DEPRECATED)
     */
    public function detail() {
        $this->redirect_deprecated();
    }

    /**
     * Delete review (DEPRECATED)
     */
    public function delete() {
        $this->redirect_deprecated();
    }

    /**
     * Update review (DEPRECATED)
     */
    public function update() {
        $this->redirect_deprecated();
    }

    /**
     * Get reviews for vendor (AJAX - DEPRECATED)
     */
    public function get_vendor_reviews() {
        $this->redirect_deprecated();
    }
}

    /**
     * Customer - Create review for vendor
     */
    public function create() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Hanya customer yang dapat memberikan review');
            redirect('dashboard');
            return;
        }

        if ($this->input->method() == 'post') {
            // Debug: Log received data
            log_message('debug', 'Review POST data: ' . print_r($this->input->post(), true));
            
            // Simple validation
            $this->form_validation->set_rules('vendor_id', 'Vendor', 'required');
            $this->form_validation->set_rules('rating', 'Rating', 'required|integer|greater_than[0]|less_than[6]');
            $this->form_validation->set_rules('komentar', 'Komentar', 'required');

            if ($this->form_validation->run() == TRUE) {
                // Check if already reviewed this vendor for this request
                $user_id = get_user_id();
                $vendor_id = $this->input->post('vendor_id');
                $request_id = $this->input->post('request_id') ?: null;
                
                if ($request_id && $this->Review_model->has_reviewed($user_id, $vendor_id, $request_id)) {
                    $this->session->set_flashdata('error', 'Anda sudah memberikan review untuk vendor ini');
                    redirect('review/my_reviews');
                    return;
                }

                $data = array(
                    'user_id' => $user_id,
                    'vendor_id' => $vendor_id,
                    'request_id' => $request_id,
                    'rating' => (int)$this->input->post('rating'),
                    'komentar' => $this->input->post('komentar'),
                    'tanggal_review' => date('Y-m-d H:i:s')
                );

                if ($this->Review_model->create($data)) {
                    $this->session->set_flashdata('success', 'Review berhasil diberikan. Terima kasih atas feedback Anda!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memberikan review. Silakan coba lagi.');
                }
            } else {
                // Debug: Show validation errors
                $errors = validation_errors();
                log_message('debug', 'Review validation errors: ' . $errors);
                $this->session->set_flashdata('error', $errors);
            }
        }

        redirect('review/my_reviews');
    }

    /**
     * Customer - View my reviews
     */
    public function my_reviews() {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $reviews = $this->Review_model->get_by_user($user_id);
        $completed_requests = $this->Vendor_request_model->get_completed_for_review($user_id);

        $data = array(
            'title' => 'Review Saya - Eventique',
            'user' => get_user_data(),
            'reviews' => $reviews,
            'completed_requests' => $completed_requests
        );

        $this->load->view('templates/header', $data);
        $this->load->view('review/my_reviews', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Vendor - View reviews received
     */
    public function vendor_reviews() {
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

        $reviews = $this->Review_model->get_by_vendor($vendor->vendor_id);
        $stats = $this->Review_model->get_vendor_stats($vendor->vendor_id);

        $data = array(
            'title' => 'Review Vendor - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'reviews' => $reviews,
            'stats' => $stats
        );

        $this->load->view('templates/header', $data);
        $this->load->view('review/vendor_reviews', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Public - View vendor reviews (for customer reference)
     */
    public function vendor($vendor_id) {
        $vendor = $this->Vendor_model->get_by_id($vendor_id);
        if (!$vendor || $vendor->status_verifikasi != 'terverifikasi') {
            $this->session->set_flashdata('error', 'Vendor tidak ditemukan');
            redirect('vendor');
            return;
        }

        $reviews = $this->Review_model->get_by_vendor($vendor_id);
        $stats = $this->Review_model->get_vendor_stats($vendor_id);

        $data = array(
            'title' => 'Review ' . $vendor->nama_usaha . ' - Eventique',
            'user' => get_user_data(),
            'vendor' => $vendor,
            'reviews' => $reviews,
            'stats' => $stats
        );

        $this->load->view('templates/header', $data);
        $this->load->view('review/vendor_public', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Delete review (customer only, own reviews)
     */
    public function delete($review_id) {
        $role = get_user_data('peran');
        if ($role != 'user') {
            $this->session->set_flashdata('error', 'Akses ditolak');
            redirect('dashboard');
            return;
        }

        $user_id = get_user_id();
        $review = $this->Review_model->get_by_id($review_id);
        
        if (!$review || $review->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Review tidak ditemukan');
            redirect('review/my_reviews');
            return;
        }

        if ($this->Review_model->delete($review_id)) {
            $this->session->set_flashdata('success', 'Review berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus review');
        }

        redirect('review/my_reviews');
    }

    /**
     * Get review form (AJAX)
     */
    public function form($vendor_id, $request_id = null) {
        $vendor = $this->Vendor_model->get_by_id($vendor_id);
        if (!$vendor) {
            echo '<p class="text-center text-muted">Vendor tidak ditemukan</p>';
            return;
        }

        echo '<div class="review-form">';
        echo '<h6>Berikan Review untuk ' . htmlspecialchars($vendor->nama_usaha) . '</h6>';
        echo form_open('review/create', array('id' => 'reviewForm'));
        echo '<input type="hidden" name="vendor_id" value="' . $vendor_id . '">';
        if ($request_id) {
            echo '<input type="hidden" name="request_id" value="' . $request_id . '">';
        }
        
        echo '<div class="mb-3">';
        echo '<label class="form-label">Rating <span class="text-danger">*</span></label>';
        echo '<div class="star-rating" id="starRating">';
        for ($i = 1; $i <= 5; $i++) {
            echo '<span class="star-btn" data-rating="' . $i . '">★</span>';
        }
        echo '</div>';
        echo '<input type="hidden" name="rating" id="ratingValue" required>';
        echo '<div class="rating-feedback" id="ratingFeedback"></div>';
        echo '</div>';
        
        echo '<div class="mb-3">';
        echo '<label class="form-label">Komentar <span class="text-danger">*</span></label>';
        echo '<textarea name="komentar" class="form-control" rows="4" placeholder="Bagikan pengalaman Anda dengan vendor ini..." required></textarea>';
        echo '</div>';
        
        echo '<div class="d-flex justify-content-end gap-2">';
        echo '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>';
        echo '<button type="submit" class="btn btn-gradient">Kirim Review</button>';
        echo '</div>';
        
        echo form_close();
        echo '</div>';

        echo '<style>
        .star-rating {
            display: flex;
            gap: 5px;
            margin: 10px 0;
        }
        
        .star-btn {
            font-size: 28px;
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }
        
        .star-btn:hover {
            color: #ffc107;
            transform: scale(1.1);
        }
        
        .star-btn.active {
            color: #ffc107;
        }
        
        .rating-feedback {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
            min-height: 20px;
        }
        
        .rating-feedback.selected {
            color: #333;
            font-weight: 600;
        }
        </style>';

        echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const stars = document.querySelectorAll(".star-btn");
            const ratingValue = document.getElementById("ratingValue");
            const ratingFeedback = document.getElementById("ratingFeedback");
            const reviewForm = document.getElementById("reviewForm");
            
            const ratingTexts = {
                1: "1 Bintang - Sangat Buruk",
                2: "2 Bintang - Buruk", 
                3: "3 Bintang - Cukup",
                4: "4 Bintang - Baik",
                5: "5 Bintang - Sangat Baik"
            };
            
            stars.forEach((star, index) => {
                star.addEventListener("click", function() {
                    const rating = parseInt(this.dataset.rating);
                    
                    // Set hidden input value
                    ratingValue.value = rating;
                    
                    // Update star display
                    stars.forEach((s, i) => {
                        if (i < rating) {
                            s.classList.add("active");
                        } else {
                            s.classList.remove("active");
                        }
                    });
                    
                    // Update feedback text
                    ratingFeedback.textContent = ratingTexts[rating];
                    ratingFeedback.classList.add("selected");
                });
                
                // Hover effect
                star.addEventListener("mouseenter", function() {
                    const rating = parseInt(this.dataset.rating);
                    stars.forEach((s, i) => {
                        if (i < rating) {
                            s.style.color = "#ffc107";
                        } else {
                            s.style.color = "#ddd";
                        }
                    });
                });
            });
            
            // Reset hover effect
            document.querySelector(".star-rating").addEventListener("mouseleave", function() {
                const currentRating = parseInt(ratingValue.value) || 0;
                stars.forEach((s, i) => {
                    if (i < currentRating) {
                        s.style.color = "#ffc107";
                    } else {
                        s.style.color = "#ddd";
                    }
                });
            });
            
            // Form submission validation
            reviewForm.addEventListener("submit", function(e) {
                const rating = ratingValue.value;
                const komentar = document.querySelector("textarea[name=komentar]").value.trim();
                
                if (!rating || rating < 1 || rating > 5) {
                    e.preventDefault();
                    alert("Silakan pilih rating bintang terlebih dahulu!");
                    return false;
                }
                
                if (!komentar) {
                    e.preventDefault();
                    alert("Silakan isi komentar terlebih dahulu!");
                    return false;
                }
                
                // Show loading state
                const submitBtn = this.querySelector("button[type=submit]");
                submitBtn.disabled = true;
                submitBtn.innerHTML = "<i class=\"bi bi-hourglass-split me-1\"></i>Mengirim...";
            });
        });
        </script>';
    }
}