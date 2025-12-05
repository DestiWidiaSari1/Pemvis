<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lagu extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load model dan helper
        $this->load->model('Lagu_model');
        $this->load->helper('url');
        $this->load->helper('form');
    }

    // Halaman utama
    public function index() {
        $data['lagu'] = $this->Lagu_model->get_all_lagu();
        $this->load->view('partials/header');
        $this->load->view('homepage', $data);
        $this->load->view('partials/footer');
    }

    // Halaman pencarian lirik
    public function cari_lirik() {
        $keyword = $this->input->get('keyword', TRUE);
        $data['keyword'] = $keyword;
        $data['hasil'] = $this->Lagu_model->search_lirik($keyword);
        $this->load->view('partials/header');
        $this->load->view('cari_lirik_view', $data);
        $this->load->view('partials/footer');
    }

    // Halaman kontak
    public function kontak() {
        $this->load->view('partials/header');
        $this->load->view('kontak_view');
        $this->load->view('partials/footer');
    }

    // Halaman lirik populer
    public function lirik_populer() {
        $data['populer'] = $this->Lagu_model->get_populer();
        $this->load->view('partials/header');
        $this->load->view('lirik_populer_view', $data);
        $this->load->view('partials/footer');
    }

    // Detail lagu
    public function detail($id_lagu) {
        $data['lagu'] = $this->Lagu_model->get_detail($id_lagu);
        $this->load->view('partials/header');
        $this->load->view('lagu_detail_view', $data);
        $this->load->view('partials/footer');
    }
}
?>