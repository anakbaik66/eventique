<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Authentication Helper
 */

if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        $CI =& get_instance();
        return $CI->session->userdata('user_id') ? TRUE : FALSE;
    }
}

if (!function_exists('get_user_id')) {
    function get_user_id() {
        $CI =& get_instance();
        return $CI->session->userdata('user_id');
    }
}

if (!function_exists('get_user_data')) {
    function get_user_data($key = NULL) {
        $CI =& get_instance();
        if ($key) {
            return $CI->session->userdata($key);
        }
        return array(
            'user_id' => $CI->session->userdata('user_id'),
            'nama' => $CI->session->userdata('nama'),
            'email' => $CI->session->userdata('email'),
            'peran' => $CI->session->userdata('peran')
        );
    }
}

if (!function_exists('require_login')) {
    function require_login() {
        $CI =& get_instance();
        if (!is_logged_in()) {
            $CI->session->set_flashdata('error', 'Silakan login terlebih dahulu');
            redirect('auth/login');
        }
    }
}
